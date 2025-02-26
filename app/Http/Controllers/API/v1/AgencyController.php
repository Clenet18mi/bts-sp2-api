<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\API\v1\Controller as Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AgencyController extends BaseController
{
    public function index(): JsonResponse
    {
        if (!Auth::user()->can('agencies-view-any')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        $agencies = DB::table('agencies')->get();
        return $this->sendResponse($agencies);
    }

    public function show(int $id): JsonResponse
    {
        if (!Auth::user()->can('agencies-read')) {
            return $this->sendError('Not allowed to perform this action.', null, 405);
        }

        $agency = DB::table('agencies')->find($id);

        if (!$agency) {
            return $this->sendError('Agency not found.', null, 404);
        }

        return $this->sendResponse($agency);
    }
}
