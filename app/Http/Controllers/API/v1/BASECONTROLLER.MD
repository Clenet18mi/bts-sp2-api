# Laravel API Filtering & Response Helper - Documentation

## Overview

A reusable method to handle dynamic filtering, sorting, and pagination in your Laravel application. Designed to keep controllers clean and responses consistent.

---

## Method Documentation

### `filter` Method

```php
/**
 * Generic method to filter resources with dynamic conditions, sorting, and pagination.
 *
 * @param Request $request Incoming HTTP request.
 * @param Model $model Base model to query.
 * @param array $allowedFilters Whitelisted columns for filtering.
 * @param array $relationships Relationships to eager load.
 * @return JsonResponse JSON response with filtered, sorted, and paginated results.
 */
protected function filter(Request $request, Model $model, array $allowedFilters = [], array $relationships = []): JsonResponse
```

#### Features:
- **Dynamic Filtering**: Allows filtering on specified columns or relationships.
- **Sorting**: Supports sorting by whitelisted columns with ascending or descending order.
- **Pagination**: Handles per-page limits and returns pagination metadata.
- **Eager Loading**: Automatically loads specified relationships to minimize query overhead.

#### Parameters:
- **`Request $request`**: The HTTP request object containing filters, sorting, and pagination info.
- **`Model $model`**: The base model to perform the query on.
- **`array $allowedFilters`** (optional): Whitelisted columns for filtering. Defaults to the model's `fillable` or `visible` attributes.
- **`array $relationships`** (optional): Relationships to eager load.

---

### Supporting Method: `applyFilterCondition`

```php
/**
 * Apply a filtering condition to a query.
 *
 * @param Builder $query Query builder instance.
 * @param string $key Filter column name.
 * @param mixed $value Filter value.
 */
protected function applyFilterCondition($query, $key, $value)
```

#### Behavior:
- Automatically applies `WHERE`, `WHERE IN`, or `LIKE` conditions based on the filter value's format:
    - **Array**: Uses `WHERE IN`.
    - **Wildcard `%`**: Uses `LIKE`.
    - **Comma-separated values**: Interprets as `WHERE IN`.
    - **Exact match**: Uses `WHERE`.

---

## Implementation Example

### Controller Usage

```php
class VehicleController extends BaseController
{
    public function index(Request $request)
    {
        return $this->filter(
            $request,
            new Vehicle(),
            // Whitelisted columns for filtering
            ['status', 'make', 'model', 'year']
        );
    }
}
```

---

## Filtering Options

### 1. **Basic Filtering**
Retrieve results by specifying column values:
```plaintext
GET /vehicles?kilometer=8000
GET /vehicles?service_date=2023-01-06
```

### 2. **Wildcard Filtering**
Filter results using partial matches:
```plaintext
GET /vehicles?licence_plate=JP%  # Matches "JP-123", "JP-408-XE"
```

### 3. **Filtering on Relationships**
Filter through relationships using `*` syntax:
```plaintext
GET /vehicles?owner*name=John
```

---

## Pagination & Sorting

### Pagination
Control result size and pages:
```plaintext
GET /vehicles?per_page=20
GET /vehicles?page=2
```

### Sorting
Sort results by column with optional order:
```plaintext
GET /vehicles?sort=year&order=desc
```
Defaults to ascending (`asc`) if `order` is not provided.

---

## Response Format

The `filter` method ensures all responses follow a consistent format:

### Example Response:
```json
{
    "success": true,
    "message": "Resources retrieved successfully",
    "meta": {
        "count": 150,
        "current_page": 1,
        "per_page": 15,
        "total_pages": 10
    },
    "data": []
}
```

### Meta Fields:
- **`count`**: Total results.
- **`current_page`**: Current page number.
- **`per_page`**: Results per page.
- **`total_pages`**: Total number of pages.

---

## Custom Responses

Use the `sendResponse` helper to simplify custom response creation:

### Success Responses:
```php
// Simple success
return $this->sendResponse($data);

// With custom message
return $this->sendResponse(
    $data,
    'Vehicles retrieved successfully'
);
```

---

## Key Features
1. **Dynamic Filtering**: Apply filters on-the-fly, including relationship filters.
2. **Sorting**: Whitelisted sorting ensures secure query ordering.
3. **Pagination**: Seamless integration with Laravel's pagination system.
4. **Eager Loading**: Minimizes database queries by pre-loading relationships.
5. **Consistent API Responses**: Includes metadata for total counts, pages, etc.

---

## Requirements
- **Laravel**: Version 8 or higher.
- **PHP**: Version 7.4 or higher.
