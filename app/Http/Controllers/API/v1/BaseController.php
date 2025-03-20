<?php

/**
 * Abstract class BaseController providing foundational methods for API controllers.
 */

namespace App\Http\Controllers\API\v1;

use /**
 * Base controller for API version 1.
 *
 * This controller serves as the foundation for all API controllers
 * in version 1 of the application. It provides common functionality
 * and middleware that can be shared across inherited controllers.
 *
 * @package App\Http\Controllers
 */
    App\Http\Controllers\Controller as Controller;
use App\Http\Filters\RequestFilter;
use App\Traits\Filter;
use /**
 * Class JsonResponse
 *
 * This class is provided by the Illuminate\Http namespace and is used to create and return JSON responses
 * within a Laravel application. It extends Symfony\Component\HttpFoundation\JsonResponse and provides
 * additional functionality to handle JSON responses specific to Laravel.
 *
 * Features:
 * - Can be used to send JSON data back to clients in a Laravel application.
 * - Automatically sets headers like Content-Type and correctly formats JSON data.
 * - Offers options for controlling JSON encoding, HTTP status codes, and response data content.
 *
 * Dependencies:
 * - Symfony\Component\HttpFoundation\JsonResponse
 *
 * Usage:
 * This class is typically used when returning API responses in applications like the sp1-api application.
 * Given that Laravel uses REST API design principles, using the JsonResponse class ensures proper handling
 * and consistency of JSON-formatted API responses.
 */
    Illuminate\Http\JsonResponse;
use /**
 * This class represents an HTTP request in the Laravel application.
 *
 * It provides methods for accessing HTTP request data, such as input parameters, cookies,
 * session information, and headers. It also facilitates validation and file handling.
 *
 * The `Request` class extends Symfony's HttpFoundation Request class, offering enhanced
 * features for easier application development in Laravel.
 */
    Illuminate\Http\Request;
use /**
 * Class representing an Eloquent Model in a Laravel application.
 *
 * This class interacts with a MySQL database and serves as the
 * base class for all models in the application.
 *
 * Functionality includes handling relationships, querying the
 * database, and managing attributes for active records.
 *
 * The application leverages the database as its primary queue
 * connection.
 *
 * @package sp1-api
 * @license MIT
 */
    Illuminate\Database\Eloquent\Model;
use /**
 * This class provides access to the authentication facilities of Laravel.
 * It acts as a facade for the authentication system, allowing straightforward
 * interaction with user authentication, session management, and more.
 *
 * Facade name: Auth
 * Facade usage: Illuminate\Support\Facades\Auth
 *
 * The 'Auth' facade provides methods for handling:
 * - User authentication
 * - Retrieving the currently authenticated user
 * - Checking user roles
 * - Managing authentication guards
 *
 * This application is connected to a MySQL database and uses the database queue driver.
 *
 * Relevant version: Laravel v11.33.2
 * Application: sp1-api
 */
    Illuminate\Support\Facades\Auth;

/**
 * Abstract class BaseController.
 *
 * Contains common methods for JSON response standardization, error response handling,
 * and filtering resources in an API context.
 */
abstract class BaseController extends Controller
{
    use Filter;
    /**
     * Create a new request filter.
     *
     * @param \Illuminate\Http\Request $request
     * @return RequestFilter
     */
    public function createRequestFilter(Request $request)
    {
        return new RequestFilter($request, $this);
    }

    /**
     * Extension point for request filtering.
     *
     * @param Request $request
     * @return \App\Http\Filters\RequestFilter
     */
    public function __invoke(Request $request)
    {
        return $this->createRequestFilter($request);
    }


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
