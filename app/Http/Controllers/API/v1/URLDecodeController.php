<?php
namespace App\Http\Controllers\API\v1;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class URLDecodeController extends BaseController
{
    /**
     * Handle requests by attempting to decode the URL
     *
     * @param Request $request
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handleDecodedRequest(Request $request): \Illuminate\Http\JsonResponse|\Symfony\Component\HttpFoundation\Response
    {
        // Original path and fully decoded path
        $originalPath = $request->path();
        $fullyDecodedPath = urldecode($originalPath);

        // Parse the fully decoded path to separate route and query
        $parsedUrl = parse_url($fullyDecodedPath);
        $decodedRoute = $parsedUrl['path'] ?? $fullyDecodedPath;
        $decodedQuery = $parsedUrl['query'] ?? '';

        // Attempt to match route with both original and decoded paths
        $routes = [
            'original' => $this->matchRoute($request),
            'decoded' => $this->matchRouteWithCustomPath($request, $decodedRoute, $decodedQuery)
        ];

        if($originalPath != $fullyDecodedPath){
            // If route is found with decoded path, handle the request
            if ($routes['decoded']) {
                // Construct new URI with decoded route and query
                $newUri = '/' . trim($decodedRoute, '/');
                if ($decodedQuery) {
                    $newUri .= '?' . $decodedQuery;
                }

                // Update request URI
                $request->server->set('REQUEST_URI', $newUri);

                // If query exists, parse and set query parameters
                if ($decodedQuery) {
                    parse_str($decodedQuery, $queryParams);
                    $request->query->replace($queryParams);
                }

                return app()->handle($request);
            }
        }

        // If no route is found, return a detailed 404 response
        return $this->sendNotFoundResponse($originalPath, $request);
    }

    /**
     * Attempt to match the route with the current request
     *
     * @param Request $request
     * @return \Illuminate\Routing\Route|null
     */
    protected function matchRoute(Request $request)
    {
        try {
            return Route::getRoutes()->match($request);
        } catch (NotFoundHttpException $e) {
            return null;
        }
    }

    /**
     * Match route with a custom path and query parameters
     *
     * @param Request $request
     * @param string $path
     * @param string $query
     * @return \Illuminate\Routing\Route|null
     */
    protected function matchRouteWithCustomPath(Request $request, string $path, string $query = '')
    {
        // Clone the request and modify its path
        $modifiedRequest = clone $request;
        $modifiedRequest->replace($request->all());

        // Set the new URI with decoded path and query
        $newUri = '/' . trim($path, '/');
        if ($query) {
            $newUri .= '?' . $query;
        }
        $modifiedRequest->server->set('REQUEST_URI', $newUri);

        // Parse and set query parameters
        if ($query) {
            parse_str($query, $queryParams);
            $modifiedRequest->query->replace($queryParams);
        }

        try {
            return Route::getRoutes()->match($modifiedRequest);
        } catch (NotFoundHttpException $e) {
            return null;
        }
    }

    /**
     * Return a detailed 404 response
     *
     * @param string $uri
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    protected function sendNotFoundResponse($uri, $request)
    {
        return response()->json([
            'error' => [
                'message' => 'Route Not Found',
                'status_code' => 404,
                'request_details' => [
                    'method' => $request->method(),
                    'original_uri' => $uri,
                    'decoded_uri' => urldecode($uri),
                ],
                'suggestions' => [
                    'Verify the endpoint URL',
                    'Check API documentation',
                    'Confirm HTTP method is correct'
                ],
                'support_links' => [
                    'documentation' => url('/docs'),
                ]
            ]
        ], 404);
    }
}
