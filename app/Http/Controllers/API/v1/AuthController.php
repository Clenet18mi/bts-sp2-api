<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\API\v2\BaseController as BaseController;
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
        $success['firstname'] = $user->firstname;
        $success['lastname'] = $user->lastname;

        return $this->sendResponse($success);
    }

    /**
     * Login api
     *
     * @return \Illuminate\Http\Response
     */

    public function login(Request $request): JsonResponse
    {
        try {
            if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
                $user = Auth::user();

                if ($user['active'] == 1) {
                    // Update the last_connexion field
                    $user->last_connexion = now();
                    $user->save();

                    $success['token'] = $user->createToken('MyApp')->plainTextToken;
                    $success['firstname'] = $user->firstname;
                    $success['lastname'] = $user->lastname;

                    return $this->sendResponse($success);
                } else {
                    return $this->sendError('Inactive account.');
                }
            } else {
                return $this->sendError('Attempt fail');
            }
        } catch (\Exception $e) {
            Log::error('Login failed: ' . $e->getMessage());
            return $this->sendError('Internal Server Error');
        }
    }
}
