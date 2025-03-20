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
     * Filter resources using a pre-built query.
     *
     * @param Request $request
     * @param Model $model
     * @param array $allowedFilters
     * @param array $relationships
     * @param \Illuminate\Database\Eloquent\Builder|null $preBuiltQuery
     * @return JsonResponse
     */
    public function filterWithQuery(
        Request $request,
        Model $model,
        array $allowedFilters = [],
        array $relationships = [],
        $preBuiltQuery = null,
        $ignoredFilter = null
    ): JsonResponse
    {
        // Start timing the request
        $startTime = microtime(true);

        // Skip standard parameters
        $standard = ['sort', 'order', 'page', 'per_page', 'ignore', 'only', 'meta_ignore', 'meta_count_only', 'only_meta'];
        $meta = [];

        // Calculate request payload size
        $payloadSize = $this->calculateRequestPayloadSize($request);

        // Start with the base query or use the pre-built query
        $query = $preBuiltQuery ?? $model->newQuery();

        // Start with the base query
        $query = $model->newQuery();

        // Process 'only' parameter for specific column selection
        $onlyColumns = $request->input('only', '');
        $onlyColumnsArray = array_filter(explode(',', $onlyColumns));

        // Eager load relationships if specified
        $eagerLoadRelationships = $relationships;
        if (!empty($onlyColumnsArray)) {
            // Collect unique relationships from 'only' columns
            $eagerLoadRelationships = array_merge(
                $relationships,
                $this->extractRelationshipsFromColumns($model, $onlyColumnsArray)
            );
        }

        // Eager load relationships
        if (!empty($eagerLoadRelationships)) {
            $query->with($eagerLoadRelationships);
        }

        $filters = $request->all();

        // Get ignored columns from the request
        $ignoredColumns = $request->input('ignore', '');
        $ignoredColumnsArray = array_filter(explode(',', $ignoredColumns));


        foreach ($filters as $key => $value) {
            // Skip standard parameters
            if (in_array($key, $standard)) {
                continue;
            }

            // Decode the value if it's a valid JSON string
            if ($value && is_string($value)) {
                $decodedValue = json_decode($value, true);
                if (json_last_error() === JSON_ERROR_NONE) {
                    $value = $decodedValue;
                }
            }

            // Check if the filter is allowed or is a relationship filter
            $isAllowedFilter = in_array($key, $allowedFilters);
            $isRelationshipFilter = strpos($key, '*') !== false;

            // Retrieve any existing operator and value
            $ids = array_column($ignoredFilter, $key);
            $predefinitedFilter = in_array($value, $ids);

            if ($isAllowedFilter || $isRelationshipFilter || $predefinitedFilter) {
                // Handle relationship filters
                if ($isRelationshipFilter) {
                    [$relation, $column] = explode('*', $key);

                    // Ensure the relationship exists
                    if (method_exists($model, $relation)) {
                        $query->whereHas($relation, function ($q) use ($column, $value) {
                            if ($column && $value !== null) {
                                // Check if the value is an array and contains an operator
                                if (is_array($value) && isset($value['operator'])) {
                                    $operator = $value['operator'];
                                    $value = $value['value'];
                                } else {
                                    // Default to '=' if no operator
                                    $operator = '=';
                                }
                                $this->applyFilterCondition($q, $column, $value, $operator);
                            }
                        });
                    } else {
                        // Return error if the relationship doesn't exist
                        return $this->sendResponse(
                            [],
                            'Relationship does not exist'
                        );
                    }
                } else {
                    // Handle direct model filters
                    // Check if the value is an array and contains an operator
                    if (is_array($value) && isset($value[0])) {
                        $operator = $value[0];
                        $value = $value[1];
                    } else {
                        // Default to '=' if no operator is specified
                        $operator = '=';
                    }

                    // Apply filter condition to the query
                    $this->applyFilterCondition($query, $key, $value, $operator);
                }
            } else {
                return $this->sendResponse(
                    [],
                    'Unauthorized filters'
                );
            }
        }

        // Handle sorting if requested
        $sortErrors = [];
        if ($request->has('sort')) {
            $sortColumn = $request->input('sort');
            $sortOrder = $request->input('order', 'asc');

            // Validate sort order
            if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
                $sortErrors[] = "Invalid sort order. Use 'asc' or 'desc'.";
            }

            // Check if sorting is on a relationship
            if (strpos($sortColumn, '*') !== false) {
                [$relation, $relationColumn] = explode('*', $sortColumn);

                // Ensure the relationship exists
                if (!method_exists($model, $relation)) {
                    $sortErrors[] = "Relationship '$relation' does not exist.";
                } else {
                    // Get the related model
                    $relatedModel = $model->$relation()->getRelated();

                    // Check if the column exists in the related model
                    if (!$relatedModel->getConnection()->getSchemaBuilder()->hasColumn($relatedModel->getTable(), $relationColumn)) {
                        $sortErrors[] = "Column '$relationColumn' does not exist in relationship '$relation'.";
                    } else {
                        // Apply relationship sorting using a subquery
                        $query->orderBy(
                            $relatedModel->select($relationColumn)
                                ->whereColumn($model->getTable() . '.' . $model->getKeyName(), $relatedModel->getTable() . '.' . $model->$relation()->getForeignKeyName())
                                ->limit(1),
                            $sortOrder
                        );
                    }
                }
            } else {
                // Validate direct model column sorting
                if (!in_array($sortColumn, $allowedFilters)) {
                    $sortErrors[] = "Column '$sortColumn' is not allowed for sorting.";
                } elseif (!$model->getConnection()->getSchemaBuilder()->hasColumn($model->getTable(), $sortColumn)) {
                    $sortErrors[] = "Column '$sortColumn' does not exist in the model.";
                } else {
                    // Apply direct model column sorting
                    $query->orderBy($sortColumn, $sortOrder);
                }
            }

            // If there are sorting errors, return them
            if (!empty($sortErrors)) {
                return $this->sendResponse(
                    [],
                    'Sorting error',
                    [
                        'sort_errors' => $sortErrors
                    ]
                );
            }
        }

        // Add pagination
        $perPage = $request->input('per_page', 15);
        $results = $query->paginate($perPage);

        // Prepare the final result set
        $filteredResults = $results->map(function ($item) use ($onlyColumnsArray, $ignoredColumnsArray) {
            // If 'only' columns are specified, select only those columns
            if (!empty($onlyColumnsArray)) {
                $selectedColumns = [];
                foreach ($onlyColumnsArray as $column) {
                    // Check if column contains a relationship
                    if (strpos($column, '*') !== false) {
                        [$relation, $relationColumn] = explode('*', $column);

                        // Load the relationship if it exists
                        if (method_exists($item, $relation)) {
                            $relationData = $item->$relation;

                            // If it's a collection (hasMany), map the column
                            if ($relationData instanceof \Illuminate\Support\Collection) {
                                $selectedColumns[$relation] = $relationData->map(function ($relItem) use ($relationColumn) {
                                    return $relItem->$relationColumn;
                                })->toArray();
                            } // If it's a single model (belongsTo, hasOne)
                            elseif ($relationData) {
                                $selectedColumns[$relation] = $relationData->$relationColumn;
                            }
                        }
                    } else {
                        // Direct model column
                        $selectedColumns[$column] = $item->$column;
                    }
                }

                // Convert to array and remove ignored columns
                $itemArray = $selectedColumns;
            } else {
                // Convert to array
                $itemArray = $item->toArray();
            }

            // Remove ignored columns
            foreach ($ignoredColumnsArray as $ignoredColumn) {
                unset($itemArray[$ignoredColumn]);
            }

            return $itemArray;
        });

        // Check for request parameters to determine meta behavior
        if (!$request->has('meta_ignore')) {
            // Default meta structure
            $meta = [
                'count' => $results->total(),
                'current_page' => $results->currentPage(),
                'per_page' => $results->perPage(),
                'total_pages' => $results->lastPage(),
                'request_details' => [
                    'processing_time' => round(microtime(true) - $startTime, 4) . ' seconds',
                    'payload_size' => $this->formatBytes($payloadSize),
                    'filter_params' => array_diff_key($request->all(), array_flip($standard)),
                ]
            ];

            // Calculate the size of the filtered results
            $resultSize = strlen(json_encode($filteredResults));
            $meta['result_details'] = [
                'result_size' => $this->formatBytes($resultSize),
            ];

            if ($request->has('only_meta')) {
                $filteredResults = null;
            }

            if ($request->has('meta_count_only')) {
                $meta = [
                    'count' => $results->total(),
                ];
            }
        }

        // Return response with results and pagination info
        return $this->sendResponse(
            $filteredResults,
            'Resources retrieved successfully',
            $meta
        );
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

    public function applyFilterCondition($query, $column, $value, $operator = '=')
    {
        // Check if the operator is valid
        $validOperators = ['=', '!=', '>', '<', '>=', '<=', 'LIKE', 'IN'];

        if (!in_array($operator, $validOperators)) {
            $operator = '='; // default to '=' if the operator is invalid
        }

        // Apply the operator to the query condition
        if ($operator === 'LIKE') {
            $query->where($column, 'LIKE', '%' . $value . '%');
        } elseif ($operator === 'IN') {
            // Assuming $value is an array for 'IN' operator
            $query->whereIn($column, $value);
        } else {
            // For all other operators like '=', '!=', '>', '<', etc.
            $query->where($column, $operator, $value);
        }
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

    /**
     * Convert bytes to human-readable format
     *
     * @param int $bytes Number of bytes
     * @param int $precision Decimal precision
     * @return string Formatted file size
     */
    protected function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }

    /**
     * Extract relationships from column names
     *
     * @param Model $model Base model
     * @param array $columns Columns to extract relationships from
     * @return array Extracted relationships
     */
    protected function extractRelationshipsFromColumns(Model $model, array $columns): array
    {
        $relationships = [];

        foreach ($columns as $column) {
            if (strpos($column, '*') !== false) {
                [$relation,] = explode('*', $column);

                // Ensure the relationship method exists
                if (method_exists($model, $relation)) {
                    $relationships[] = $relation;
                }
            }
        }

        return array_unique($relationships);
    }

    /**
     * Calculate request payload size across different request types
     *
     * @param Request $request
     * @return int
     */
    protected function calculateRequestPayloadSize(Request $request): int
    {
        // Try multiple methods to get request size
        $payloadSize = 0;

        // 1. Check content first
        $content = $request->getContent();
        if (!empty($content)) {
            $payloadSize = strlen($content);
        }

        // 2. If content is empty, check query parameters
        if ($payloadSize === 0) {
            $queryParams = $request->query();
            if (!empty($queryParams)) {
                $payloadSize = strlen(http_build_query($queryParams));
            }
        }

        // 3. If still 0, check all input
        if ($payloadSize === 0) {
            $allInput = $request->all();
            if (!empty($allInput)) {
                $payloadSize = strlen(json_encode($allInput));
            }
        }

        return $payloadSize;
    }

    public function getAgencyId()
    {
        $controller = new UserController();
        return $controller->getAgencyIdUser(Auth::user()->id);
    }

    public function getAgentId()
    {
        $controller = new UserController();
        return $controller->getAgentIdUser(Auth::user()->id);
    }

    public function getCompanyId()
    {
        $controller = new UserController();
        return $controller->getCompanyIdUser(Auth::user()->id);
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
