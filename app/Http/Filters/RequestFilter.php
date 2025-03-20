<?php

namespace App\Http\Filters;

use Illuminate\Http\JsonResponse;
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

    private $ignoredFilter;
    protected array $allowedFilters = [];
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

    public function where($column, $operator = '=', $value = null)
    {
        $this->ignoredFilter[] = [$column => [$operator, $value]];
        $this->request->merge([$column => [$operator, $value]]);
        return $this;
    }

    /**
     * Apply the filter to the model.
     *
     * @param \Illuminate\Database\Eloquent\Model $model
     * @param array $allowedFilters
     * @param array $relationships
     * @return \Illuminate\Http\JsonResponse
     */
    public function activateFiltering(Model $model): JsonResponse
    {
        if ($this->query === null) {
            $this->query = $model->newQuery();
        } else {
            // Transfer the existing query conditions to the model query
            $this->query->setModel($model);
        }

        return $this->controller->filterWithQuery(
            $this->request,
            $model,
            //$this->allowedFilters,
            //$this->relationships,
            [],
            [],
            $this->query,
            $this->ignoredFilter
        );
    }

    public function allowedFilters(...$allowedFilters)
    {
        $this->allowedFilters = $allowedFilters;
        return $this;
    }

    public function relationships(...$relationships)
    {
        $this->relationships = $relationships;
        return $this;
    }
}
