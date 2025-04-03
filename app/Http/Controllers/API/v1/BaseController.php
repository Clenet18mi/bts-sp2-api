<?php

namespace App\Http\Controllers\API\v1;

use App\Http\Controllers\Controller as Controller;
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
    /**
     * Send a standardized JSON response with comprehensive metadata.
     *
     * @param mixed $result The primary data to be returned
     * @param string|null $message Optional message describing the result
     * @param array $meta Optional additional metadata
     * @return JsonResponse
     */
    protected function sendResponse($result, ?string $message = "success", array $meta = []): JsonResponse
    {
        // Prepare the base response structure
        $response = [
            'success' => true,
            'message' => $message,
        ];

        // Add metadata if provided
        if (!empty($meta)) {
            $response['meta'] = $meta;
        }

        if ($result !== null) {
            // Add data to the request
            $response['data'] = $result;
        }

        return response()->json($response);
    }

    /**
     * return error response.
     *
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

    public function allowedTo(...$abilities)
    {
        foreach ($abilities as $ability) {
            if (!Auth::user()->can($ability)) {
                return $this->sendError('Not allowed to perform this action.', null, 405);
            }
        }
        return true;
    }
}
