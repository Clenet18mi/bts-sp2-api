<?php

namespace App\Http\Controllers\API\v1;

use App\Models\Loan;
use App\Models\Reservation;
use App\Models\User;
use App\Models\Vinyl;
use Carbon\Carbon;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use \Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Laravel\Sanctum\PersonalAccessToken;
use strawberrydev\Siftify\Siftify;
use function Laravel\Prompts\table;

class UserController extends BaseController
{
    public function index(Request $request): JsonResponse
    {
        $this->IgnorePolicyVerified();

        $token = $request->bearerToken();

        if (!$token) {
            return $this-> sendError(null , 'No token provided', 403);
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

    /**
     * @throws AuthorizationException
     */
    public function reservations(Request $request): JsonResponse
    {
        $this->verifyPolicies(User::class, 'viewAny');
        $id = Auth::user()->id;
        $data = Siftify::for($request)
            ->filterOnModel(new Reservation())
            ->allowedFilters()
            ->relationships('user', 'vinyl')
            ->withWhereConditions(
                ['deleted_at', null],
                ['user_id', $id],
                ['reservation_date','>',Carbon::now()->format("Y-m-d H:i:s")],
                ['status', 'pending']
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }

    public function all(Request $request): JsonResponse
    {
        $this->verifyPolicies(User::class, 'viewAny');

        $data = Siftify::for($request)
            ->filterOnModel(new User)
            ->allowedFilters('id', 'username', 'roles.name', 'email', 'last_name', 'first_name')
            ->relationships('roles')
            ->withWhereConditions(
                ['roles.name', 'utilisateur'],
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }

    public function allActive(Request $request): JsonResponse
    {
        $this->verifyPolicies(User::class, 'viewAny');

        $data = Siftify::for($request)
            ->filterOnModel(new User)
            ->allowedFilters('id', 'username', 'roles.name', 'email', 'last_name', 'first_name')
            ->relationships('roles')
            ->withWhereConditions(
                ['roles.name', 'utilisateur'],
                ['is_active', 1]
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }

    public function store(Request $request)
    {
        $this->verifyPolicies(User::class, 'create');

        DB::beginTransaction();
        try {
            $userData = $request->only([
                'username', 'email', 'password', 'last_name', 'first_name',
                'phone', 'address', 'birth_date', 'status', 'profile_image', 'is_active'
            ]);
            if (isset($userData['password'])) {
                $userData['password'] = Hash::make($userData['password']);
            }
            $userData['registration_date'] = now();
            $user = User::create($userData);
            $user->assignRole('utilisateur');
            DB::commit();
            return $this->sendResponse(
                $user->fresh(['roles']),
                'User created successfully.'
            );
        } catch (\Exception $e) {
            DB::rollBack();
            return $this->sendError('An error occurred while creating the user.', $e->getMessage(), 500);
        }
    }
    public function loansCurrent(Request $request): JsonResponse
    {
        $this->verifyPolicies(User::class, 'viewAny');
        $id = Auth::user()->id;
        $data = Siftify::for($request)
            ->filterOnModel(new loan)
            ->allowedFilters('user_id')
            ->relationships('user', 'copy')
            ->withWhereConditions(
                ['deleted_at', null],
                ['user_id', $id],
                ['status','active']
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }
    public function loansHistory(Request $request): JsonResponse
    {
        $this->verifyPolicies(User::class, 'viewAny');
        $id = Auth::user()->id;
        $data = Siftify::for($request)
            ->filterOnModel(new loan)
            ->allowedFilters('user_id')
            ->relationships('user', 'copy')
            ->withWhereConditions(
                ['deleted_at', null],
                ['user_id', $id],
                ['status','returned']
            )
            ->paginate()
            ->get()->toArray();

        return $this->sendSiftifyData($data);
    }
}
