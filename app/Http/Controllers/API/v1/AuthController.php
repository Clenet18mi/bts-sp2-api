<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\API\v1\BaseController as BaseController;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

class AuthController extends BaseController
{
    /**
     * Register api
     *
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
            'c_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return $this->sendError('Validation Error.', $validator->errors());
        }

        $input = $request->all();
        $input['password'] = bcrypt($input['password']);
        $user = User::create($input);
        $success['token'] = $user->createToken('MyApp')->plainTextToken;
        $success['first_name'] = $user->first_name;
        $success['last_name'] = $user->last_name;

        return $this->sendResponse($success);
    }

    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */

    public function login(Request $request): JsonResponse
    {
        $this->IgnorePolicyVerified();

        try {
            // Validate the request data
            $validator = Validator::make($request->all(), [
                'email' => 'required|email',
                'password' => 'required',
            ]);

            // Check if validation fails
            if ($validator->fails()) {
                return $this->sendError('Validation Error', $validator->errors(), 422);
            }

            // Attempt to authenticate the user
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $user = Auth::user();

                // Check if the user account is active
                if ($user->is_active == 1) {
                    // Update the last_connexion field
                    $user->last_connexion = now();
                    $user->save();

                    // Generate a new token for the user
                    $success['token'] = $user->createToken('MyApp')->plainTextToken;
                    $success['first_name'] = $user->first_name;
                    $success['last_name'] = $user->last_name;

                    return $this->sendResponse($success, 'Login successful.');
                } else {
                    return $this->sendError('Inactive account.', [], 403);
                }
            } else {
                return $this->sendError('Invalid credentials.', [], 401);
            }
        } catch (\Exception $e) {
            // Log the error and return a generic error message
            Log::error('Login failed: ' . $e->getMessage());
            return $this->sendError('Internal Server Error' . $e->getMessage(), [], 500);
        }
    }
}
