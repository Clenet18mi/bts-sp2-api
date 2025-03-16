<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Agent;
use App\Models\Client;
use App\Models\Company;
use App\Models\user;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use \Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Sanctum\PersonalAccessToken;
use function Laravel\Prompts\table;

class UserController extends BaseController
{
    public function loans(Request $request): JsonResponse
    {
        return $this->sendError('Not allowed to do this action', null, 405);
    }
}
