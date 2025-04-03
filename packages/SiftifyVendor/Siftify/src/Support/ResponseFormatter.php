<?php

namespace SiftifyVendor\Siftify\Support;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Config;
use SiftifyVendor\Siftify\Siftify;

class ResponseFormatter
{
    protected Siftify $siftify;

    public function __construct(Siftify $siftify)
    {
        $this->siftify = $siftify;
    }

    public function formatResponse($results): array
    {
        $config = Config::get('siftify.response_format', []);
        $errors = $this->siftify->getErrors();

        $response = [
                $config['success_key'] ?? 'success' => empty($errors),
                $config['message_key'] ?? 'message' => empty($errors) ? ($config['success_message'] ?? 'Resources retrieved successfully')
                : 'There were errors processing some filters'
        ];

        if (!empty($errors)) {
            $response[$config['errors_key'] ?? 'errors'] = $errors;
        }

        if (Config::get('siftify.meta.enabled', true)) {
            $response[$config['meta_key'] ?? 'meta'] = $this->getMetaData($results);
        }

        $appends = $this->siftify->getAppends();
        if (!empty($appends)) {
            $response = array_merge($response, $appends);
        }

        if ($config['wrap_data'] ?? true) {
            $response[$config['data_key'] ?? 'data'] = $results instanceof LengthAwarePaginator ?
                $results->items() : $results->toArray();
        } else {
            $response = array_merge($response, $results instanceof LengthAwarePaginator ?
                $results->items() : $results->toArray());
        }

        return $response;
    }

    public function formatErrorResponse(): array
    {
        $config = Config::get('siftify.response_format', []);
        $errors = $this->siftify->getErrors();

        $response = [
                $config['success_key'] ?? 'success' => false,
                $config['message_key'] ?? 'message' => $config['success_message'] ?? 'Error processing request',
                $config['errors_key'] ?? 'errors' => $errors,
                $config['data_key'] ?? 'data' => []
        ];

        if (Config::get('siftify.meta.enabled', true)) {
            $response[$config['meta_key'] ?? 'meta'] = [
                'request_details' => [
                    'processing_time' => round(microtime(true) - $this->siftify->getStartTime(), 4) . ' seconds',
                    'payload_size' => $this->formatBytes($this->siftify->getPayloadSize()),
                    'filter_params' => array_diff_key(
                        $this->siftify->getRequest()->all(),
                        array_flip(Config::get('siftify.standard_parameters', []))
                    )
                ]
            ];
        }

        return $response;
    }

    public function getMetaData($results): array
    {
        $metaConfig = Config::get('siftify.meta', []);

        if ($results instanceof LengthAwarePaginator) {
            $meta = [
                'count' => $results->total(),
                'pagination' => [
                    'current_page' => $results->currentPage(),
                    'per_page' => $results->perPage(),
                    'total_pages' => $results->lastPage(),
                    'from' => $results->firstItem(),
                    'to' => $results->lastItem(),
                    'next_page_url' => $results->nextPageUrl(),
                    'prev_page_url' => $results->previousPageUrl(),
                    'has_more_pages' => $results->hasMorePages(),
                ],
            ];
        } else {
            $meta = [
                'count' => $results->count(),
            ];
        }

        if ($metaConfig['include_request_details'] ?? true) {
            $requestDetails = [];

            if ($metaConfig['include_execution_time'] ?? true) {
                $requestDetails['processing_time'] = round(microtime(true) - $this->siftify->getStartTime(), 4) . ' seconds';
            }

            if ($metaConfig['include_payload_size'] ?? true) {
                $requestDetails['payload_size'] = $this->formatBytes($this->siftify->getPayloadSize());
            }

            if ($metaConfig['include_filter_params'] ?? true) {
                $requestDetails['filter_params'] = array_diff_key(
                    $this->siftify->getRequest()->all(),
                    array_flip(Config::get('siftify.standard_parameters', []))
                );
            }

            if (!empty($requestDetails)) {
                $meta['request_details'] = $requestDetails;
            }
        }

        if ($metaConfig['include_result_size'] ?? true) {
            $meta['result_details'] = [
                'result_size' => $this->formatBytes(strlen(json_encode($results instanceof LengthAwarePaginator ? $results->items() : $results))),
            ];
        }

        if ($this->siftify->getRequest()->has('include')) {
            $meta['includes'] = explode(',', $this->siftify->getRequest()->input('include'));
        }

        if (!empty($this->allowedFilters)) {
            $meta['allowed_filters'] = $this->allowedFilters;
        }

        if (!empty($this->relationships)) {
            $meta['loaded_relationships'] = $this->relationships;
        }

        // Add model information
        if (isset($this->model)) {
            $meta['model_info'] = [
                'class' => get_class($this->model),
                'table' => $this->model->getTable(),
                'connection' => $this->model->getConnectionName() ?: 'default',
            ];
        }

        return $meta;
    }

    public function formatBytes(int $bytes, int $precision = 2): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];

        $bytes = max($bytes, 0);
        $pow = floor(($bytes ? log($bytes) : 0) / log(1024));
        $pow = min($pow, count($units) - 1);

        $bytes /= (1 << (10 * $pow));

        return round($bytes, $precision) . ' ' . $units[$pow];
    }
}
