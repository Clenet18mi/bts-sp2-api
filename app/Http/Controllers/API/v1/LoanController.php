<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Loan;
use App\Models\Penalty;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use strawberrydev\Siftify\Siftify;

class LoanController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $this->allowedTo('loan-view-any');

        return Siftify::for($request)
            ->filterOnModel(new Loan)
            ->relationships('user', 'createdByUser', 'copy', 'copy.vinyl')
            ->allowedFilters('user.last_name', 'user.first_name', 'copy.vinyl.title', 'copy.vinyl.album')
            ->paginate()
            ->get()->toJson();
    }

    /**
     * Display a listing of the resource.
     */
    public function active(Request $request)
    {
        $this->allowedTo('loan-view-any');

        return Siftify::for($request)
            ->filterOnModel(new Loan)
            ->relationships('user', 'createdByUser', 'copy', 'copy.vinyl')
            ->allowedFilters('user.last_name', 'user.first_name', 'copy.vinyl.title', 'copy.vinyl.album')
            ->withWhereConditions(
                ["status", "!=", "returned"]
            )
            ->paginate()
            ->get()->toJson();
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Request $request)
    {
        return Siftify::for($request)
            ->filterOnModel(new Loan)
            ->allowedFilters('release_date', 'avg_rating')
            ->relationships('user', 'createdByUser', 'copy', 'copy.vinyl', 'copy.vinyl.artists')
            ->withWhereConditions(
                ['id', $id],
            )
            ->get()->toJson();
    }

    /**
     * Process a vinyl return
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function return(Request $request)
    {
        // Validate the request
        $validator = Validator::make($request->all(), [
            'loan_id' => 'required|exists:loans,id',
            'return_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Find the loan
            $loan = Loan::findOrFail($request->loan_id);

            // Check if already returned
            if ($loan->return_date !== null || $loan->status !== 'active') {
                return response()->json([
                    'success' => false,
                    'message' => 'This vinyl has already been returned'
                ], 400);
            }

            // Process the return
            $returnDate = Carbon::parse($request->return_date);
            $loan->return_date = $returnDate;
            $loan->notes = $request->notes;
            $loan->status = 'returned';
            $loan->save();

            // Update vinyl availability - use status instead of is_available
            $loan->copy()->update(['status' => 'available']);

            // Calculate late fee if applicable
            $lateFee = 0;
            $dueDate = Carbon::parse($loan->due_date);

            if ($returnDate > $dueDate) {
                $daysLate = $returnDate->diffInDays($dueDate);
                $lateFee = $daysLate * 0.50;

                // Create a penalty record if there's a late fee
                if ($lateFee > 0) {
                    Penalty::create([
                        'user_id' => $loan->user_id,
                        'loan_id' => $loan->id,
                        'type' => 'late_return',
                        'amount' => $lateFee,
                        'reason' => 'Late return: ' . $daysLate . ' day(s) overdue',
                        'issue_date' => now(),
                        'due_date' => now()->addDays(14), // Give 14 days to pay the penalty
                        'status' => 'pending',
                        'issued_by_user_id' => auth()->id() ?? 1 // Use authenticated user or default admin
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Vinyl returned successfully',
                'data' => [
                    'loan' => $loan->fresh(['user', 'copy.vinyl']),
                    'late_fee' => $lateFee
                ]
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to process return',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created loan in storage.
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function store(Request $request)
    {
        $this->allowedTo('loan-create');

        // Validate the request
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'copy_id' => 'required|exists:vinyl_copies,id',
            'loan_date' => 'required|date|before_or_equal:today',
            'due_date' => 'required|date|after_or_equal:loan_date',
            'notes' => 'nullable|string|max:500',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Validation errors',
                'errors' => $validator->errors()
            ], 422);
        }

        DB::beginTransaction();

        try {
            // Check if vinyl copy is available
            $copy = DB::table('vinyl_copies')->where('id', $request->copy_id)->first();

            if (!$copy || $copy->status !== 'disponible') {
                return response()->json([
                    'success' => false,
                    'message' => 'This vinyl copy is not available for loan'
                ], 400);
            }

            // Create new loan
            $loan = Loan::create([
                'user_id' => $request->user_id,
                'copy_id' => $request->copy_id,
                'loan_date' => $request->loan_date,
                'due_date' => $request->due_date,
                'status' => 'active',
                'notes' => $request->notes,
                'created_by_user_id' => auth()->id() ?? 1
            ]);

            // Update vinyl copy status
            DB::table('vinyl_copies')
                ->where('id', $request->copy_id)
                ->update(['status' => 'on_loan', 'circulation_count' => DB::raw('circulation_count + 1')]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Loan created successfully',
                'data' => $loan->fresh(['user', 'copy.vinyl'])
            ]);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Failed to create loan',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
