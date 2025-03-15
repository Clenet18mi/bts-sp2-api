<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Vinyl;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VinylController extends BaseController
{

    /**
     * @param Request $request
     * @return JsonResponse
     */
    public function index(Request $request)
    {
        if (!Auth::user()->can('vinyls-view-any')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        return $this->filter(
            $request,
            new Vinyl(),
            // Whitelisted columns for filtering
            []
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }


    /**
     * @param $id
     * @param Request $request
     * @return JsonResponse
     */
    public function show($id, Request $request)
    {
        if (!Auth::user()->can('vinyls-read')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        // force merge to only get the current agent.
        $request->merge(['id' => $id]);


        return $this->filter(
            $request,
            new Vinyl(),
            ['id'],
            ['genres','artists','categories','publishers','tags']
        );


//        return $this->filter(
//            $request,
//            new Vinyl(),
//            // Whitelisted columns for filtering
//            []
//        );
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vinyl $vinyl)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vinyl $vinyl)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vinyl $vinyl)
    {
        //
    }
}
