<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller as Controller;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

/**
 * Abstract class BaseController.
 *
 * Contains common methods for JSON response standardization, error response handling,
 * and filtering resources in an API context.
 */
abstract class BaseController extends Controller
{
    use AuthorizesRequests;

    /**
     * Flag to track if policy verification has been performed
     */
    protected $policyVerified = false;

    /**
     * Constructor to reset the policy verification flag
     */
    public function __construct()
    {
        $this->policyVerified = false;
    }

    /**
     * Verify if the current user is authorized to perform the given abilities on the model.
     *
     * @param object|string $model The model or model class to check policies against
     * @param string $ability
     * @param object|null $instance
     * @return bool|JsonResponse
     */
    public function verifyPolicies(object|string $model, string $ability, object $instance = null)
    {
        try {
            if($instance){
                $model = [$model, $instance];
            }
            if (!$this->authorize($ability, $model)->allowed()) {
                abort($this->sendError('Not allowed to perform this action.', null, 403));
            }

            // Mark that policy verification has been performed
            $this->policyVerified = true;
            return true;
        } catch (AuthorizationException $e) {
            abort($this->sendError('Not allowed to perform this action.', null, 403));
        }
    }

    /**
     * Check if policies have been verified, and return error if not
     *
     * @return bool|JsonResponse
     */
    protected function checkPolicyVerification()
    {
        if (!$this->policyVerified) {
            return $this->sendError('Policy verification required but not performed.', null, 403);
        }
        return true;
    }

    /**
     * Send a standardized JSON response with comprehensive metadata.
     *
     * @param mixed $data The primary data to be returned
     * @param string|null $message Optional message describing the result
     * @param array $meta Optional additional metadata
     * @return JsonResponse
     */
    protected function sendResponse($data, ?string $message = "success", array $meta = [], $error = null, $success = true): JsonResponse
    {
        // Check if policy verification has been performed
        $policyCheck = $this->checkPolicyVerification();

        if ($policyCheck !== true) {
            return $policyCheck;
        }

        // Prepare the base response structure
        $response = [
            'success' => $success,
            'message' => $message,
        ];

        if (!empty($error)) {
            $response['error'] = $error;
        }

        // Add metadata if provided
        if (!empty($meta)) {
            $response['meta'] = $meta;
        }

        if ($data !== null) {
            // Add data to the response
            $response['data'] = $data;
        } else {
            $response['data'] = [];
        }

        return response()->json($response);
    }

    /**
     * Return error response.
     *
     * @param string $error
     * @param mixed $errorMessages
     * @param int $code
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendError($error, $errorMessages = [], $code = 404)
    {
        $response = [
            'success' => false,
            'message' => $error,
        ];

        if (!empty($errorMessages)) {
            $response['data'] = $errorMessages;
        }

        return response()->json($response, $code);
    }

    public function sendSiftifyData($data): JsonResponse
    {
        return $this->sendResponse($data['data'], $data['message'], $data['meta'] ?? null, $data['error'] ?? null, $data['success']);
    }

    public function IgnorePolicyVerified()
    {
        $this->policyVerified = true;
    }
}
