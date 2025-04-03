<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

trait Filter
{
    /**
     * Standard parameters that are not considered filters
     */
    private array $standardParameters = [
        'sort', 'order', 'page', 'per_page', 'ignore', 'only',
        'meta_ignore', 'meta_count_only', 'only_meta', 'group_by'
    ];

    private Request $request;
    private Model $model;
    private array $allowedFilters;
    private array $relationships;
    private ?Builder $query;
    private ?array $ignoredFilter;
    private array $meta = [];

    /**
     * Filter resources using a pre-built query.
     *
     * @param Request $request
     * @param Model $model
     * @param array $allowedFilters
     * @param array $relationships
     * @param Builder|null $preBuiltQuery
     * @param array|null $ignoredFilter
     * @return JsonResponse
     */
    public function filterWithQuery(
        Request $request,
        Model   $model,
        array   $allowedFilters = [],
        array   $relationships = [],
        ?Builder $preBuiltQuery = null,
        ?array $ignoredFilter = null
    ): JsonResponse {
        $this->request = $request;
        $this->model = $model;
        $this->allowedFilters = $allowedFilters;
        $this->relationships = $relationships;
        $this->ignoredFilter = $ignoredFilter;
        $this->query = $preBuiltQuery ?? $model->newQuery();
        $this->meta = [];

        // Meta
        $startTime = microtime(true);  // Start timing the request
        $payloadSize = $this->calculateRequestPayloadSize();

        // Process 'only' parameter for specific column selection
        $onlyColumns = $request->input('only', '');
        $onlyColumnsArray = array_filter(explode(',', $onlyColumns));

        // Get ignored columns from the request
        $ignoredColumns = $request->input('ignore', '');
        $ignoredColumnsArray = array_filter(explode(',', $ignoredColumns));

        // Load relationships
        $this->loadRelationships($onlyColumnsArray);

        // Apply filters
        $filterResult = $this->applyFilters();
        if ($filterResult instanceof JsonResponse) {
            return $filterResult;
        }

        // Apply group by
        $groupResult = $this->applyGroupBy();
        if ($groupResult instanceof JsonResponse) {
            return $groupResult;
        }

        // Apply sorting
        $sortResult = $this->applySorting();
        if ($sortResult instanceof JsonResponse) {
            return $sortResult;
        }

        // Add pagination
        $perPage = $request->input('per_page', 15);
        $results = $this->query->paginate($perPage);

        // Process results
        $filteredResults = $this->processResults($results, $onlyColumnsArray, $ignoredColumnsArray);

        // Build meta information
        $this->buildMetaInformation($results, $payloadSize, $filteredResults, $startTime);

        // Return response
        return $this->sendResponse(
            $this->request->has('only_meta') ? null : $filteredResults,
            'Resources retrieved successfully',
            $this->meta
        );
    }

    /**
     * Apply group by based on request parameters
     *
     * @return true|JsonResponse True if group by applied successfully, JsonResponse on error
     */
    private function applyGroupBy()
    {
        if (!$this->request->has('group_by')) {
            return true;
        }

        $groupByColumns = $this->request->input('group_by');
        $groupByArray = array_filter(explode(',', $groupByColumns));
        $groupByErrors = [];

        foreach ($groupByArray as $groupByItem) {
            // Check if grouping is on a relationship
            if ($this->isRelationshipFilter($groupByItem)) {
                $result = $this->applyRelationshipGroupBy($groupByItem, $groupByErrors);
                if (!$result) {
                    continue;
                }
            } else {
                $result = $this->applyDirectGroupBy($groupByItem, $groupByErrors);
                if (!$result) {
                    continue;
                }
            }
        }

        // Return errors if any
        if (!empty($groupByErrors)) {
            return $this->sendResponse(
                [],
                'Group by error',
                [
                    'group_by_errors' => $groupByErrors
                ]
            );
        }

        return true;
    }

    /**
     * Apply direct model column grouping
     *
     * @param string $groupByColumn
     * @param array &$groupByErrors
     * @return bool
     */
    private function applyDirectGroupBy(string $groupByColumn, array &$groupByErrors): bool
    {
        // Validate direct model column grouping
        if (!in_array($groupByColumn, $this->allowedFilters)) {
            $groupByErrors[] = "Column '$groupByColumn' is not allowed for grouping.";
            return false;
        }

        if (!$this->model->getConnection()->getSchemaBuilder()->hasColumn($this->model->getTable(), $groupByColumn)) {
            $groupByErrors[] = "Column '$groupByColumn' does not exist in the model.";
            return false;
        }

        // Apply direct model column grouping
        $this->query->groupBy($this->model->getTable() . '.' . $groupByColumn);
        return true;
    }

    /**
     * Apply relationship grouping
     *
     * @param string $groupByItem
     * @param array &$groupByErrors
     * @return bool
     */
    private function applyRelationshipGroupBy(string $groupByItem, array &$groupByErrors): bool
    {
        [$relationPath, $relationColumn] = $this->parseRelationshipFilter($groupByItem);
        $relationParts = explode('.', $relationPath);
        $baseRelation = $relationParts[0];

        // Ensure the relationship exists
        if (!method_exists($this->model, $baseRelation)) {
            $groupByErrors[] = "Relationship '$baseRelation' does not exist.";
            return false;
        }

        // For simple relationships
        if (count($relationParts) === 1) {
            // Get the related model
            $relatedModel = $this->model->$baseRelation()->getRelated();
            $relatedTable = $relatedModel->getTable();

            // Check if the column exists in the related model
            if (!$relatedModel->getConnection()->getSchemaBuilder()->hasColumn($relatedTable, $relationColumn)) {
                $groupByErrors[] = "Column '$relationColumn' does not exist in relationship '$baseRelation'.";
                return false;
            }

            // Join the related table
            $foreignKey = $this->model->$baseRelation()->getForeignKeyName();
            $localKey = $this->model->getKeyName();

            // Get proper join type based on relationship type
            $relationReflection = new \ReflectionMethod($this->model, $baseRelation);
            $returnType = $relationReflection->getReturnType();
            $isOneToMany = false;

            if ($returnType) {
                $className = $returnType->getName();
                $isOneToMany = stripos($className, 'HasMany') !== false ||
                    stripos($className, 'BelongsToMany') !== false;
            }

            // Add join based on relationship type
            if ($isOneToMany) {
                // For one-to-many join on foreign key
                $this->query->leftJoin(
                    $relatedTable,
                    $this->model->getTable() . '.' . $localKey,
                    '=',
                    $relatedTable . '.' . $foreignKey
                );
            } else {
                // For many-to-one join on local key
                $this->query->leftJoin(
                    $relatedTable,
                    $this->model->getTable() . '.' . $foreignKey,
                    '=',
                    $relatedTable . '.' . $localKey
                );
            }

            // Group by the related column
            $this->query->groupBy($relatedTable . '.' . $relationColumn);

            // Make sure we also select the main table's primary key
            $this->query->addSelect($this->model->getTable() . '.*');

            return true;
        } else {
            // For nested relationships
            $groupByErrors[] = "Grouping on nested relationships is not yet supported.";
            return false;
        }
    }

    /**
     * Load relationships based on request and columns
     *
     * @param array $onlyColumnsArray
     * @return void
     */
    private function loadRelationships(array $onlyColumnsArray): void
    {
        $eagerLoadRelationships = $this->relationships;

        if (!empty($onlyColumnsArray)) {
            $extractedRelationships = $this->extractRelationshipsFromColumns($onlyColumnsArray);
            $eagerLoadRelationships = array_merge($eagerLoadRelationships, $extractedRelationships);
        }

        if (!empty($eagerLoadRelationships)) {
            $this->query->with($eagerLoadRelationships);
        }
    }

    /**
     * Extract relationships from column names
     *
     * @param array $columns Columns to extract relationships from
     * @return array Extracted relationships
     */
    protected function extractRelationshipsFromColumns(array $columns): array
    {
        $relationships = [];

        foreach ($columns as $column) {
            if (strpos($column, '*') !== false) {
                [$relation,] = explode('*', $column);

                // Ensure the relationship method exists
                if (method_exists($this->model, $relation)) {
                    $relationships[] = $relation;
                }
            }
        }

        return array_unique($relationships);
    }

    /**
     * Apply filters from the request
     *
     * @return true|JsonResponse True if filters applied successfully, JsonResponse on error
     */
    private function applyFilters()
    {
        $filters = $this->request->all();

        foreach ($filters as $key => $value) {
            // Skip standard parameters
            if (in_array($key, $this->standardParameters)) {
                continue;
            }

            // Decode JSON string values
            $value = $this->decodeJsonValue($value);

            // Check if filter is allowed
            $isAllowedFilter = in_array($key, $this->allowedFilters);
            $isRelationshipFilter = $this->isRelationshipFilter($key);
            $isPredefinedFilter = $this->isPredefinedFilter($key, $value);

            if ($isAllowedFilter || $isRelationshipFilter || $isPredefinedFilter) {
                if ($isRelationshipFilter) {
                    $result = $this->applyRelationshipFilter($key, $value);
                    if ($result instanceof JsonResponse) {
                        return $result;
                    }
                } else {
                    $this->applyDirectFilter($key, $value);
                }
            } else {
                return $this->sendResponse([], 'Unauthorized filters');
            }
        }

        return true;
    }

    /**
     * Check if a filter key represents a relationship
     * Handles both simple relation*field format and dot notation relation.field
     *
     * @param string $key
     * @return bool
     */
    private function isRelationshipFilter(string $key): bool
    {
        return strpos($key, '*') !== false || strpos($key, '.') !== false;
    }

    /**
     * Parse relationship filter key into parts
     *
     * @param string $key
     * @return array [relationPath, column]
     */
    private function parseRelationshipFilter(string $key): array
    {
        // Handle traditional star notation (relation*field)
        if (strpos($key, '*') !== false) {
            [$relation, $column] = explode('*', $key);
            return [$relation, $column];
        }

        // Handle dot notation (relation.field)
        if (strpos($key, '.') !== false) {
            $parts = explode('.', $key);
            $column = array_pop($parts);
            $relationPath = implode('.', $parts);
            return [$relationPath, $column];
        }

        return [$key, ''];
    }

    /**
     * Decode JSON string value if valid
     *
     * @param mixed $value
     * @return mixed
     */
    private function decodeJsonValue($value)
    {
        if ($value && is_string($value)) {
            $decodedValue = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                return $decodedValue;
            }
        }

        return $value;
    }

    /**
     * Check if filter is predefined in ignoredFilter
     *
     * @param string $key
     * @param mixed $value
     * @return bool
     */
    private function isPredefinedFilter(string $key, $value): bool
    {
        if (!$this->ignoredFilter) {
            return false;
        }

        $ids = array_column($this->ignoredFilter, $key);
        return in_array($value, $ids);
    }

    /**
     * Apply relationship filter
     *
     * @param string $key
     * @param mixed $value
     * @return true|JsonResponse
     */
    private function applyRelationshipFilter(string $key, $value)
    {
        [$relationPath, $column] = $this->parseRelationshipFilter($key);

        // Handle nested relationships with dot notation
        $relationParts = explode('.', $relationPath);
        $baseRelation = $relationParts[0];

        if (!method_exists($this->model, $baseRelation)) {
            return $this->sendResponse([], "Relationship '$baseRelation' does not exist");
        }

        // Apply filter using whereHas
        $this->query->whereHas($relationPath, function ($q) use ($column, $value) {
            if ($column && $value !== null) {
                // Extract operator and value
                [$operator, $filterValue] = $this->extractOperatorAndValue($value);
                $this->applyFilterCondition($q, $column, $filterValue, $operator);
            }
        });

        return true;
    }

    /**
     * Apply direct model filter
     *
     * @param string $key
     * @param mixed $value
     * @return void
     */
    private function applyDirectFilter(string $key, $value): void
    {
        [$operator, $filterValue] = $this->extractOperatorAndValue($value);
        $this->applyFilterCondition($this->query, $key, $filterValue, $operator);
    }

    /**
     * Extract operator and value from filter value
     *
     * @param mixed $value
     * @return array [operator, value]
     */
    private function extractOperatorAndValue($value): array
    {
        // Check if the value is an array with operator and value
        if (is_array($value) && isset($value['operator']) && isset($value['value'])) {
            return [$value['operator'], $value['value']];
        }

        // Check if the value is an indexed array with operator and value
        if (is_array($value) && isset($value[0]) && isset($value[1])) {
            return [$value[0], $value[1]];
        }

        // Default to '=' operator
        return ['=', $value];
    }

    /**
     * Apply filter condition to query
     *
     * @param Builder $query
     * @param string $column
     * @param mixed $value
     * @param string $operator
     * @return void
     */
    public function applyFilterCondition(Builder $query, string $column, $value, string $operator = '='): void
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
            // Ensure $value is an array for 'IN' operator
            $query->whereIn($column, (array)$value);
        } else {
            // For all other operators like '=', '!=', '>', '<', etc.
            $query->where($column, $operator, $value);
        }
    }

    /**
     * Apply sorting based on request parameters
     *
     * @return true|JsonResponse True if sorting applied successfully, JsonResponse on error
     */
    private function applySorting()
    {
        if (!$this->request->has('sort')) {
            return true;
        }

        $sortColumn = $this->request->input('sort');
        $sortOrder = $this->request->input('order', 'asc');
        $sortErrors = [];

        // Validate sort order
        if (!in_array(strtolower($sortOrder), ['asc', 'desc'])) {
            $sortErrors[] = "Invalid sort order. Use 'asc' or 'desc'.";
        }

        // Check if sorting is on a relationship
        if ($this->isRelationshipFilter($sortColumn)) {
            $result = $this->applyRelationshipSort($sortColumn, $sortOrder, $sortErrors);
        } else {
            $result = $this->applyDirectSort($sortColumn, $sortOrder, $sortErrors);
        }

        // Return errors if any
        if (!empty($sortErrors)) {
            return $this->sendResponse(
                [],
                'Sorting error',
                [
                    'sort_errors' => $sortErrors
                ]
            );
        }

        return true;
    }

    /**
     * Apply relationship sorting
     *
     * @param string $sortColumn
     * @param string $sortOrder
     * @param array &$sortErrors
     * @return bool
     */
    private function applyRelationshipSort(string $sortColumn, string $sortOrder, array &$sortErrors): bool
    {
        [$relationPath, $relationColumn] = $this->parseRelationshipFilter($sortColumn);
        $relationParts = explode('.', $relationPath);
        $baseRelation = $relationParts[0];

        // Ensure the relationship exists
        if (!method_exists($this->model, $baseRelation)) {
            $sortErrors[] = "Relationship '$baseRelation' does not exist.";
            return false;
        }

        // For simple relationships
        if (count($relationParts) === 1) {
            // Get the related model
            $relatedModel = $this->model->$baseRelation()->getRelated();

            // Check if the column exists in the related model
            if (!$relatedModel->getConnection()->getSchemaBuilder()->hasColumn($relatedModel->getTable(), $relationColumn)) {
                $sortErrors[] = "Column '$relationColumn' does not exist in relationship '$baseRelation'.";
                return false;
            }

            // Apply relationship sorting using a subquery
            $this->query->orderBy(
                $relatedModel->select($relationColumn)
                    ->whereColumn(
                        $this->model->getTable() . '.' . $this->model->getKeyName(),
                        $relatedModel->getTable() . '.' . $this->model->$baseRelation()->getForeignKeyName()
                    )
                    ->limit(1),
                $sortOrder
            );
        } else {
            // For nested relationships, use a join-based approach
            // This is simplified - implement a more robust approach for production
            $sortErrors[] = "Sorting on nested relationships is not yet supported.";
            return false;
        }

        return true;
    }

    /**
     * Apply direct model column sorting
     *
     * @param string $sortColumn
     * @param string $sortOrder
     * @param array &$sortErrors
     * @return bool
     */
    private function applyDirectSort(string $sortColumn, string $sortOrder, array &$sortErrors): bool
    {
        // Validate direct model column sorting
        if (!in_array($sortColumn, $this->allowedFilters)) {
            $sortErrors[] = "Column '$sortColumn' is not allowed for sorting.";
            return false;
        }

        if (!$this->model->getConnection()->getSchemaBuilder()->hasColumn($this->model->getTable(), $sortColumn)) {
            $sortErrors[] = "Column '$sortColumn' does not exist in the model.";
            return false;
        }

        // Apply direct model column sorting
        $this->query->orderBy($sortColumn, $sortOrder);
        return true;
    }

    /**
     * Process and transform paginated results
     *
     * @param \Illuminate\Pagination\LengthAwarePaginator $results
     * @param array $onlyColumnsArray
     * @param array $ignoredColumnsArray
     * @return Collection
     */
    private function processResults($results, array $onlyColumnsArray, array $ignoredColumnsArray): Collection
    {
        return $results->map(function ($item) use ($onlyColumnsArray, $ignoredColumnsArray) {
            // If 'only' columns are specified, select only those columns
            if (!empty($onlyColumnsArray)) {
                $itemArray = $this->processOnlyColumns($item, $onlyColumnsArray);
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
    }

    /**
     * Process only selected columns
     *
     * @param Model $item
     * @param array $onlyColumnsArray
     * @return array
     */
    private function processOnlyColumns(Model $item, array $onlyColumnsArray): array
    {
        $selectedColumns = [];

        foreach ($onlyColumnsArray as $column) {
            // Check if column contains a relationship
            if (strpos($column, '*') !== false) {
                [$relation, $relationColumn] = explode('*', $column);

                // Load the relationship if it exists
                if (method_exists($item, $relation)) {
                    $relationData = $item->$relation;

                    // If it's a collection (hasMany), map the column
                    if ($relationData instanceof Collection) {
                        $selectedColumns[$relation] = $relationData->map(function ($relItem) use ($relationColumn) {
                            return $relItem->$relationColumn;
                        })->toArray();
                    }
                    // If it's a single model (belongsTo, hasOne)
                    elseif ($relationData) {
                        $selectedColumns[$relation] = $relationData->$relationColumn;
                    }
                }
            } else {
                // Direct model column
                $selectedColumns[$column] = $item->$column;
            }
        }

        return $selectedColumns;
    }

    /**
     * Build meta information for the response
     *
     * @param \Illuminate\Pagination\LengthAwarePaginator $results
     * @param int $payloadSize
     * @param Collection $filteredResults
     * @param float $startTime
     * @return void
     */
    private function buildMetaInformation($results, int $payloadSize, Collection $filteredResults, float $startTime): void
    {
        if ($this->request->has('meta_ignore')) {
            return;
        }

        if ($this->request->has('meta_count_only')) {
            $this->meta = [
                'count' => $results->total(),
            ];
            return;
        }

        // Default meta structure
        $this->meta = [
            'count' => $results->total(),
            'current_page' => $results->currentPage(),
            'per_page' => $results->perPage(),
            'total_pages' => $results->lastPage(),
            'request_details' => [
                'processing_time' => round(microtime(true) - $startTime, 4) . ' seconds',
                'payload_size' => $this->formatBytes($payloadSize),
                'filter_params' => array_diff_key($this->request->all(), array_flip($this->standardParameters)),
            ]
        ];

        // Add group by info to meta if used
        if ($this->request->has('group_by')) {
            $this->meta['request_details']['group_by'] = $this->request->input('group_by');
        }

        // Calculate the size of the filtered results
        $resultSize = strlen(json_encode($filteredResults));
        $this->meta['result_details'] = [
            'result_size' => $this->formatBytes($resultSize),
        ];
    }

    /**
     * Calculate request payload size across different request types
     *
     * @return int
     */
    protected function calculateRequestPayloadSize(): int
    {
        // Try multiple methods to get request size
        $payloadSize = 0;

        // 1. Check content first
        $content = $this->request->getContent();
        if (!empty($content)) {
            $payloadSize = strlen($content);
        }

        // 2. If content is empty, check query parameters
        if ($payloadSize === 0) {
            $queryParams = $this->request->query();
            if (!empty($queryParams)) {
                $payloadSize = strlen(http_build_query($queryParams));
            }
        }

        // 3. If still 0, check all input
        if ($payloadSize === 0) {
            $allInput = $this->request->all();
            if (!empty($allInput)) {
                $payloadSize = strlen(json_encode($allInput));
            }
        }

        return $payloadSize;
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
}
