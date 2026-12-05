<?php

namespace FoskyM\OAuthCenter\Middlewares;

use Flarum\Settings\SettingsRepositoryInterface;
use Illuminate\Support\Arr;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ResourceScopeFieldsMiddleware implements MiddlewareInterface
{
    protected $settings;

    public function __construct(SettingsRepositoryInterface $settings)
    {
        $this->settings = $settings;
    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        $response = $handler->handle($request);
        if ($scopes = $request->getAttribute('oauth.scopes')) {
            return $this->filterResponse($response, $scopes);
        }

        return $response;
    }

    private function filterResponse(Response $response, $scopes): Response
    {
        $origin = json_decode((string) $response->getBody(), true);
        if (!is_array($origin)) {
            return $response;
        }

        $visible_fields = [];

        foreach ($scopes as $scope) {
            $rawFields = (string) ($scope['visible_fields'] ?? '');
            if ($rawFields !== '') {
                $visible_fields = array_merge($visible_fields, explode(',', $rawFields));
            }
        }

        $visible_fields = array_unique(array_values(array_filter(array_map('trim', $visible_fields))));

        if (empty($visible_fields)) {
            return $response;
        }

        $data = [];
        foreach ($visible_fields as $visible_field) {
            if (Arr::has($origin, $visible_field)) {
                Arr::set($data, $visible_field, Arr::get($origin, $visible_field));
            }
        }

        return new JsonResponse($data, $response->getStatusCode());
    }
}
