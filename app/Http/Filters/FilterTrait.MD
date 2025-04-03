# Filter Trait API Documentation

## Introduction

The `Filter` trait provides a powerful, consistent way to filter, sort, group, and paginate database results in your Laravel application. It offers a standardized RESTful approach to querying your data with minimal code duplication.

## Features

- **Filtering**: Apply dynamic filters to your database queries
- **Sorting**: Sort results by any allowed column in ascending or descending order
- **Grouping**: Group results by specific columns or relationships
- **Pagination**: Easily paginate results with configurable page size
- **Column Selection**: Select only specific columns to include in results
- **Column Exclusion**: Exclude specific columns from results
- **Relationship Handling**: Filter, sort, and group by related model attributes
- **Performance Metrics**: Get detailed performance information about your requests

## Installation

1. Copy the `Filter` trait to your application's `app/Traits` directory
2. Use the trait in your controllers or services:

```php
use App\Traits\Filter;

class YourController extends Controller
{
    use Filter;

    // Your controller methods here
}
```

## Basic Usage

```php
public function index(Request $request)
{
    return $this->filterWithQuery(
        $request,
        new YourModel(),
        ['id', 'name', 'email', 'status'], // Allowed filters
        ['relation1', 'relation2']         // Eager loaded relationships
    );
}
```

## Request Parameters

### Standard Parameters

The following parameters are reserved and used for special functionality:

| Parameter | Description | Example |
|-----------|-------------|---------|
| `sort` | Column to sort by | `?sort=created_at` |
| `order` | Sort direction (asc/desc) | `?order=desc` |
| `page` | Current page number | `?page=2` |
| `per_page` | Number of results per page | `?per_page=25` |
| `ignore` | Comma-separated columns to exclude | `?ignore=created_at,updated_at` |
| `only` | Comma-separated columns to include | `?only=id,name,email` |
| `group_by` | Comma-separated columns to group by | `?group_by=status,category` |
| `meta_ignore` | Excludes meta information | `?meta_ignore=1` |
| `meta_count_only` | Only returns count in meta | `?meta_count_only=1` |
| `only_meta` | Only returns meta information | `?only_meta=1` |

### Filtering

Any parameter not listed above is treated as a filter, if allowed:

```
/api/users?email=john@example.com&status=active
```

#### Advanced Filtering

You can use operators for more complex filtering:

```
/api/users?age=[">=", 18]
```

Or using the object notation:

```
/api/users?age={"operator": ">=", "value": 18}
```

#### Supported Operators

- `=` (equal, default)
- `!=` (not equal)
- `>` (greater than)
- `<` (less than)
- `>=` (greater than or equal)
- `<=` (less than or equal)
- `LIKE` (SQL LIKE query)
- `IN` (SQL IN query for arrays)

### Relationship Filtering

Filter by related model attributes using `*` or `.` notation:

```
/api/posts?author*name=John
```

Or using dot notation:

```
/api/posts?author.name=John
```

### Sorting

Sort by a specific column:

```
/api/users?sort=name&order=asc
```

### Grouping

Group results by one or more columns:

```
/api/orders?group_by=status,customer_id
```

Group by relationship columns:

```
/api/orders?group_by=customer*country
```

### Pagination

Control page size and current page:

```
/api/users?page=2&per_page=25
```

### Column Selection

Include only specific columns:

```
/api/users?only=id,name,email
```

Include relationship columns:

```
/api/posts?only=id,title,author*name
```

### Column Exclusion

Exclude specific columns:

```
/api/users?ignore=password,remember_token
```

### Meta Information

Get only the meta information:

```
/api/users?only_meta=1
```

Get only the count:

```
/api/users?meta_count_only=1
```

Exclude meta information completely:

```
/api/users?meta_ignore=1
```

## Advanced Usage

### Pre-built Queries

You can use pre-built queries for more complex filtering logic:

```php
public function index(Request $request)
{
    $query = YourModel::where('is_active', true)
                      ->whereHas('subscription', function($q) {
                          $q->where('status', 'active');
                      });

    return $this->filterWithQuery(
        $request,
        new YourModel(),
        ['id', 'name', 'email'],
        ['subscription', 'profile'],
        $query
    );
}
```

### Ignored Filters

You can define specific filters to be ignored:

```php
public function index(Request $request)
{
    return $this->filterWithQuery(
        $request,
        new YourModel(),
        ['id', 'name', 'email'],
        ['subscription'],
        null,
        [
            ['user_id' => auth()->id()]
        ]
    );
}
```

## Response Format

### Success Response

```json
{
  "success": true,
  "message": "Resources retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "John Doe",
      "email": "john@example.com",
      "status": "active"
    },
    {
      "id": 2,
      "name": "Jane Smith",
      "email": "jane@example.com",
      "status": "inactive"
    }
  ],
  "meta": {
    "count": 100,
    "current_page": 1,
    "per_page": 15,
    "total_pages": 7,
    "request_details": {
      "processing_time": "0.0253 seconds",
      "payload_size": "32 B",
      "filter_params": {
        "status": "active"
      },
      "group_by": "status"
    },
    "result_details": {
      "result_size": "1.2 KB"
    }
  }
}
```

### Error Response

```json
{
  "success": false,
  "message": "Unauthorized filters",
  "data": []
}
```

## Filter Method API Reference

### `filterWithQuery` Method

```php
public function filterWithQuery(
    Request $request,
    Model $model,
    array $allowedFilters = [],
    array $relationships = [],
    ?Builder $preBuiltQuery = null,
    ?array $ignoredFilter = null
): JsonResponse
```

#### Parameters

| Parameter | Type | Description |
|-----------|------|-------------|
| `$request` | `Request` | The HTTP request object |
| `$model` | `Model` | The Eloquent model to query |
| `$allowedFilters` | `array` | Array of column names that can be filtered |
| `$relationships` | `array` | Array of relationship names to eager load |
| `$preBuiltQuery` | `?Builder` | Optional pre-built query to start with |
| `$ignoredFilter` | `?array` | Optional array of filters to ignore |

#### Return Value

Returns a `JsonResponse` with the filtered data and meta information.

## Examples

### Basic Filtering

```
GET /api/users?status=active&age=[">=", 18]
```

### Relationship Filtering

```
GET /api/posts?author*name=John&category.name=Technology
```

### Sorting & Pagination

```
GET /api/products?sort=price&order=desc&page=2&per_page=20
```

### Column Selection & Exclusion

```
GET /api/users?only=id,name,email&ignore=created_at,updated_at
```

### Grouping

```
GET /api/sales?group_by=product_id,region&sort=total&order=desc
```

### Combined Example

```
GET /api/orders?status=completed&customer*country=USA&group_by=customer_id&sort=total_amount&order=desc&page=1&per_page=15&only=id,order_number,total_amount,customer*name
```

## Best Practices

1. **Security**: Always define allowed filters to prevent SQL injection
2. **Performance**: Use indexes on columns frequently used for filtering
3. **Relationships**: Eager load relationships to prevent N+1 problems
4. **Pagination**: Always use pagination for large datasets
5. **Column Selection**: Use `only` parameter to reduce payload size
6. **Grouping**: Use indexes on columns used for grouping

## Error Handling

The trait returns appropriate error responses for:

- Unauthorized filters
- Invalid relationship paths
- Invalid sort columns
- Invalid group by columns
- Database errors

## Advanced Topics

### Custom Filter Implementation

For complex filtering logic, you can extend the trait:

```php
protected function applyCustomFilters(Builder $query, Request $request): void
{
    if ($request->has('date_range')) {
        $range = json_decode($request->input('date_range'), true);
        $query->whereBetween('created_at', [$range['from'], $range['to']]);
    }
}
```

### Relationship Loading Optimization

For deep relationship hierarchies, you can optimize loading:

```php
public function index(Request $request)
{
    $relationships = [
        'author' => function($query) {
            $query->select('id', 'name', 'profile_image');
        },
        'comments' => function($query) {
            $query->latest()->limit(5);
        }
    ];

    return $this->filterWithQuery(
        $request,
        new Post(),
        ['title', 'body', 'status'],
        $relationships
    );
}
```

## Compatibility

- PHP 7.4+
- Laravel 8.0+
- MySQL 5.7+ / PostgreSQL 10+

## License

None
