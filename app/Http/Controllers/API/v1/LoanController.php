<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LoanController extends BaseController
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if (!Auth::user()->can('loan-view-any')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        return $this($request)
            ->relationships('user', 'createdByUser', 'copy', 'copy.vinyl')
            ->activateFiltering(new Loan());
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Request $request)
    {
        if (!Auth::user()->can('loan-read')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        // force merge to only get the current agent.
        $request->merge(['id' => $id]);

        return $this($request)
            ->where('id', '=', $id)
            ->relationships('user', 'createdByUser', 'copy', 'copy.vinyl')
            ->activateFiltering(new Loan());
    }
}
