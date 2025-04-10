<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Loan;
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
            ->allowedFilters('release_date','avg_rating')
            ->relationships('user', 'createdByUser', 'copy', 'copy.vinyl', 'copy.vinyl.artists')
            ->withWhereConditions(
                ['id', $id],
            )
            ->get()->toJson();
    }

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

        try {
            // Find the loan
            $loan = Loan::findOrFail($request->loan_id);

            // Check if already returned
            if ($loan->return_date !== null) {
                return response()->json([
                    'success' => false,
                    'message' => 'This vinyl has already been returned'
                ], 400);
            }

            // Process the return
            $returnDate = Carbon::parse($request->return_date);
            $loan->return_date = $returnDate;
            $loan->return_notes = $request->notes;

            // Calculate late fee if applicable
            $lateFee = 0;
            if ($returnDate > $loan->due_date) {
                $daysLate = $returnDate->diffInDays($loan->due_date);
                $lateFee = $daysLate * 0.50;
            }

            $loan->late_fee = $lateFee;
            $loan->save();

            // Update vinyl availability
            $loan->copy()->update(['is_available' => true]);

            return response()->json([
                'success' => true,
                'message' => 'Vinyl returned successfully',
                'data' => [
                    'loan' => $loan,
                    'late_fee' => $lateFee
                ]
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to process return',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
