<?php
namespace App\Http\Filters;

use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Http\Controllers\API\v1\BaseController;

class RequestFilter
{
    /**
     * The request instance.
     *
     * @var \Illuminate\Http\Request
     */
    protected $request;

    /**
     * The query builder instance.
     *
     * @var \Illuminate\Database\Eloquent\Builder
     */
    protected $query;

    /**
     * The base controller instance.
     *
     * @var \App\Http\Controllers\API\v1\BaseController
     */
    protected $controller;

    /**
     * Filters to ignore when processing.
     *
     * @var array
     */
    private $ignoredFilters = [];

    /**
     * Allowed filters for the query.
     *
     * @var array
     */
    protected array $allowedFilters = [];

    /**
     * Relationships to include in the query.
     *
     * @var array
     */
    protected array $relationships = [];

    /**
     * Create a new request filter instance.
     *
     * @param \Illuminate\Http\Request $request
     * @param \App\Http\Controllers\API\v1\BaseController $controller
     */
    public function __construct(Request $request, BaseController $controller)
    {
        $this->request = $request;
        $this->controller = $controller;
    }

    /**
     * Add a where clause to the query.
     *
     * @param string $column
     * @param string $operator
     * @param mixed $value
     * @return $this
     */
    public function where($column, $operator = '=', $value = null)
    {
        // Handle the case where only 2 arguments are provided (column and value)
        if ($value === null && func_num_args() === 2) {
            $value = $operator;
            $operator = '=';
        }

        $this->ignoredFilters[] = [$column => [$operator, $value]];
        $this->request->merge([$column => [$operator, $value]]);

        // Apply the where clause directly to the query if it exists
        if ($this->query) {
            $this->query->where($column, $operator, $value);
        }

        return $this;
    }

    /**
     * Set the model to filter on.
     *
     * @param \Illuminate\Database\Eloquent\Model $model
     * @return $this
     */
    public function filterOnModel(Model $model)
    {
        if ($this->query === null) {
            $this->query = $model->newQuery();
        } else {
            // Transfer the existing query conditions to the model query
            $this->query->setModel($model);
        }

        return $this;
    }

    /**
     * Execute the filtering process.
     *
     * @return mixed
     */
    public function startFiltering()
    {
        if (!empty($this->relationships)) {
            $this->query->with($this->relationships);
        }

        return $this->controller->filterWithQuery(
            $this->request,
            $this->query->getModel(),
            $this->allowedFilters,
            $this->relationships,
            $this->query,
            $this->ignoredFilters
        );
    }

    /**
     * Set the allowed filters.
     *
     * @param mixed ...$allowedFilters
     * @return $this
     */
    public function allowedFilters(...$allowedFilters)
    {
        $this->allowedFilters = $allowedFilters;
        return $this;
    }

    /**
     * Set the relationships to eager load.
     *
     * @param mixed ...$relationships
     * @return $this
     */
    public function relationships(...$relationships)
    {
        $this->relationships = $relationships;
        return $this;
    }

    /**
     * Create a new instance of the filter and start chaining.
     *
     * @param \Illuminate\Http\Request $request
     * @return static
     */
    public static function for(Request $request, BaseController $controller)
    {
        return new static($request, $controller);
    }
}
