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
        $this->allowedTo('loan-view-any');

        return $this($request)
            ->relationships('user', 'createdByUser', 'copy', 'copy.vinyl')
            ->filterOnModel(new Loan)
            ->startFiltering();
    }

    /**
     * Display the specified resource.
     */
    public function show($id, Request $request)
    {
        $this->allowedTo('loan-read');

        return $this($request)
            ->where('id', '=', $id)
            ->relationships('user', 'createdByUser', 'copy', 'copy.vinyl', 'copy.vinyl.artists')
            ->filterOnModel(new Loan)
            ->startFiltering();
    }
}
