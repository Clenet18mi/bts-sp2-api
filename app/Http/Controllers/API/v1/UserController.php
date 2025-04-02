<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Agent;
use App\Models\Client;
use App\Models\Company;
use App\Models\Loan;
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
    public function loans(int $id,Request $request): JsonResponse
    {
//        $this->allowedTo('vinyls-view-any');

        return $this($request)->where('deleted_at', '=', null)
            ->allowedFilters('user_id')
            ->relationships('user','copy')
            ->activateFiltering(new loan());
    }

    public function all(Request $request): JsonResponse
    {
        return $this($request)
            //->where('roles.name', '!=', 'utilisateur')
            ->allowedFilters('id', 'username')
            ->relationships('roles')
            ->activateFiltering(new User);
    }

    public function index(Request $request): JsonResponse
    {
        $token = $request->bearerToken();

        if (!$token) {
            return response()->json(['message' => 'No token provided'], 401);
        }

        try {
            if (Auth::guard('sanctum')->check()) {
                $user = Auth::user();

                $roles = $user->roles;

                $roleNames = $roles->pluck('name');

                return $this->sendResponse([
                    'user' => $user,
                    'roles' => $roleNames,
                ]);
            } else {
                return $this->sendError('Token is invalid or expired', null, 401);
            }
        } catch (\Exception $e) {
            return $this->sendError('Invalid token', null, 401);
        }
    }
}
