<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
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
        // dd($request);

        return true;
    }
}
