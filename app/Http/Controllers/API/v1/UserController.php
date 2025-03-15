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
    // Use for token validation in the different applications
    /**
     * @param Request $request
     * @return JsonResponse
     */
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

    public function profile(): JsonResponse
    {
        if (Auth::user()->can('users-read')) {
            if (Auth::guard('sanctum')->check()) {
                $user = Auth::user();

                return $this->sendResponse([$user]);
            } else {
                return $this->sendError('Token is invalid or expired', null, 401);
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    /**
     * @return JsonResponse
     */
    public function permissions(): JsonResponse
    {
        if (Auth::user()->can('users-read')) {
            if (Auth::guard('sanctum')->check()) {
                $user = Auth::user();
                $permissions = $user->getAllPermissions()->pluck('name');

                return $this->sendResponse([$permissions]);
            } else {
                return $this->sendError('Token is invalid or expired', null, 401);
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function updatePassword(Request $request): JsonResponse
    {
        // Check if the user has the necessary permission
        if (!Auth::user()->can('users-update')) {
            return $this->sendError('Not allowed to do this action', null, 405);
        }

        // Check if the user is authenticated via Sanctum
        if (!Auth::guard('sanctum')->check()) {
            return $this->sendError('Token is invalid or expired', null, 401);
        }

        // Validate the request data
        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:8',
        ]);

        // Get the authenticated user
        $user = Auth::user();

        // Verify the current password
        if (!Hash::check($request->current_password, $user->password)) {
            return $this->sendError('Current password is incorrect', null, 400);
        }

        // Update the password
        $user->password = Hash::make($request->new_password);
        $user->save();

        // Return a success response
        return $this->sendResponse([], 'Password updated successfully.');
    }

    public function show($id): JsonResponse
    {
        if (Auth::user()->can('users-read')) {
            $user = User::with([])->findOrFail($id);

            if (!$user) {
                return $this->sendError('User not found', null, 404);
            }

            return $this->sendResponse($user);
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    public function organization()
    {
        if (Auth::user()->can('users-read')) {
            if ($this->getCompanyIdUser(Auth::user()->id)) {
                return $this->sendResponse(
                    Company::with('subscription')
                        ->where('id', $this->getCompanyIdUser(Auth::user()->id))
                        ->get()
                );
            } else {
                return $this->sendResponse(DB::table('agencies')->where("id", $this->getAgencyIdUser(Auth::user()->id))->get());
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }

    /**
     * @return JsonResponse
     */
    public function all()
    {
        if (!Auth::user()->can('users-view-any')) {
            return $this->sendError('Not allowed to do this action', null, 405);
        }

        $userId = Auth::user()->id;

        // Check for company ID
        $companyId = $this->getCompanyIdUser($userId);
        if ($companyId) {
            $clients = Client::with(['user'])->where('company_id', $companyId)->get();
            return $this->sendResponse($clients);
        }

        // Check for agency ID
        $agencyId = $this->getAgencyIdUser($userId);
        if ($agencyId) {
            $agents = Agent::with(['user'])->where('agency_id', $agencyId)->get();
            return $this->sendResponse($agents);
        }

        // Error if neither company ID nor agency ID is found
        return $this->sendError('Unable to determine company or agency ID', null, 405);
    }

    /**
     * @return JsonResponse
     */
    public function booker()
    {
        // Check if the user has the 'users-view-any' permission
        if (!Auth::user()->can('users-view-any')) {
            return $this->sendError('Not allowed to do this action', null, 405);
        }

        $userId = Auth::user()->id;

        // Check for company ID
        $companyId = $this->getCompanyIdUser($userId);
        if ($companyId) {
            // Get clients with the 'client-manager' role
            $clients = Client::with(['user'])
                ->whereHas('user', function ($query) {
                    $query->role('client-booker'); // Filter users by role
                })
                ->where('company_id', $companyId)
                ->get();

            return $this->sendResponse($clients);
        }

        // Error if neither company ID nor agency ID is found
        return $this->sendError('Unable to determine company or agency ID');
    }

    /**
     * @param user $user
     * @return JsonResponse
     */
    public function toggleStatus(User $user)
    {
        // Get the authenticated user
        $authUser = Auth::user();

        // Check if the authenticated user has the "client-manager" role
        if (!$authUser->hasRole('client-manager')) {
            return $this->sendError('Not allowed to perform this action');
        }

        // Check if the authenticated user is trying to toggle their own status
        if ($authUser->id === $user->id) {
            return $this->sendError('You cannot toggle your own status');
        }

        // Get the company ID of the authenticated user
        $authUserCompanyId = $this->getCompanyIdUser($authUser->id);

        // Get the company ID of the user being edited
        $userCompanyId = $this->getCompanyIdUser($user->id);

        // Check if both users belong to the same company
        if ($authUserCompanyId !== $userCompanyId) {
            return $this->sendError('You can only toggle status for users in the same company', null, 403);
        }

        // Toggle the active status
        $user->active = !$user->active;
        $user->save();

        // Return a success response
        return $this->sendResponse($user);
    }


    // Ensure the authenticated user has the "client-manager" role
    private function checkClientManagerRole()
    {
        $authUser = Auth::user();
        if (!$authUser->hasRole('client-manager')) {
            abort(403, 'Not allowed to perform this action.');
        }
    }

    // Ensure the user belongs to the same company as the authenticated user
    private function checkSameCompany($userId)
    {
        $authUser = Auth::user();
        $authUserCompanyId = $this->getCompanyIdUser($authUser->id);
        $userCompanyId = $this->getCompanyIdUser($userId);

        if ($authUserCompanyId !== $userCompanyId) {
            abort(403, 'You can only manage users in the same company.');
        }
    }

    // Store a new user
    public function store(Request $request)
    {
        $this->checkClientManagerRole();

        // Validate request
        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
        ]);

        if ($validator->fails()) {
            return $this->sendError($validator->errors()); // Return validation errors
        }

        $authUser = Auth::user();
        $companyId = $this->getCompanyIdUser($authUser->id);

        // Create the user
        $user = new User();
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;
        $user->password = Hash::make($request->password);
        $user->active = 1;
        $user->save();

        if (!$user->id) {
            return $this->sendError('User creation failed.');
        }

        // Assign the user to the company
        DB::table('clients')->insert([
            'user_id' => $user->id,
            'company_id' => $companyId,
        ]);

        // Assign the "client-booker" role
        $user->assignRole('client-booker');

        return $this->sendResponse($user, 'User created successfully with role client-booker.');
    }

    // Update a user
    public function update(Request $request, $id)
    {
        if (!Auth::user()->can('users-update')) {
            return $this->sendError('Not allowed to do this action', null, 405);
        }

        $this->checkClientManagerRole();
        $this->checkSameCompany($id);

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|string|min:8',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validator fail');
        }

        $user = User::findOrFail($id);
        $user->first_name = $request->first_name;
        $user->last_name = $request->last_name;
        $user->email = $request->email;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return $this->sendResponse($user);
    }

    // Delete a user
    public function destroy($id)
    {
        $this->checkClientManagerRole();
        $this->checkSameCompany($id);

        $user = User::find($id);

        if (!$user) {
            return $this->sendError('User not found');
        }

        $user->delete();

        return $this->sendResponse($user);
    }

    /**
     * @return JsonResponse
     */
    public function loans(): JsonResponse
    {
        if (Auth::user()->can('user-view-loan')) {
            if (Auth::guard('sanctum')->check()) {
                $user = Auth::user();

                return $this->sendResponse([$user]);
            } else {
                return $this->sendError('Token is invalid or expired', null, 401);
            }
        } else {
            return $this->sendError('Not allowed to do this action', null, 405);
        }
    }
}
