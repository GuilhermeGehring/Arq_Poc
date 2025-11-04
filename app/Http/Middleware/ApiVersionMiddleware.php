<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class ApiVersionMiddleware
{
    /**
     * Handle an incoming request and ensure it targets a supported API version.
     */
    public function handle(Request $request, Closure $next, ?string $version = null): Response
    {
        $supportedVersions = config('api.versions', []);
        $defaultVersion = config('api.default', $supportedVersions[0] ?? 'v1');

        $requestedVersion = $version
            ?? $request->route('version')
            ?? $request->header('X-Api-Version')
            ?? $request->header('Accept-Version')
            ?? $defaultVersion;

        if (! in_array($requestedVersion, $supportedVersions, true)) {
            return $this->unsupportedVersionResponse($requestedVersion, $supportedVersions);
        }

        app()->instance('api.version', $requestedVersion);
        $request->attributes->set('api_version', $requestedVersion);

        return $next($request);
    }

    /**
     * @param  string  $requestedVersion
     * @param  list<string>  $supportedVersions
     */
    private function unsupportedVersionResponse(string $requestedVersion, array $supportedVersions): JsonResponse
    {
        return response()->json([
            'message' => 'A versao informada da API nao e suportada.',
            'requested_version' => $requestedVersion,
            'supported_versions' => $supportedVersions,
        ], Response::HTTP_NOT_FOUND);
    }
}
