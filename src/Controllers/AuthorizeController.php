<?php

/*
 * This file is part of foskym/flarum-oauth-center.
 *
 * Copyright (c) 2024 FoskyM.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */
namespace FoskyM\OAuthCenter\Controllers;

use Flarum\Http\RequestUtil;
use Flarum\Settings\SettingsRepositoryInterface;
use FoskyM\OAuthCenter\Models\Record;
use FoskyM\OAuthCenter\OAuth;
use Illuminate\Support\Arr;
use Laminas\Diactoros\Response\HtmlResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class AuthorizeController implements RequestHandlerInterface
{
    protected $settings;

    public function __construct(SettingsRepositoryInterface $settings)
    {
        $this->settings = $settings;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $actor = RequestUtil::getActor($request);
        $actor->assertRegistered();

        if (!$actor->hasPermission('foskym-oauth-center.use-oauth')) {
            return new HtmlResponse('Don\'t have the permissions of oauth');
        }

        $params = (array) $request->getParsedBody();

        $oauth = new OAuth($this->settings);
        $server = $oauth->server();
        $oauthRequest = $oauth->request()::createFromGlobals();
        $oauthResponse = $oauth->response();

        if (!$server->validateAuthorizeRequest($oauthRequest, $oauthResponse)) {
            return new HtmlResponse(
                (string) $oauthResponse->getResponseBody(),
                $oauthResponse->getStatusCode(),
                $oauthResponse->getHttpHeaders()
            );
        }

        $rawAuthorized = Arr::get($params, 'is_authorized', false);
        $isAuthorized = filter_var($rawAuthorized, FILTER_VALIDATE_BOOLEAN);

        if ($isAuthorized) {
            Record::create([
                'client_id' => Arr::get($params, 'client_id'),
                'user_id' => $actor->id,
                'authorized_at' => date('Y-m-d H:i:s'),
            ]);
        }

        $server->handleAuthorizeRequest($oauthRequest, $oauthResponse, $isAuthorized, $actor->id);

        return new HtmlResponse(
            (string) $oauthResponse->getResponseBody(),
            $oauthResponse->getStatusCode(),
            $oauthResponse->getHttpHeaders()
        );
    }
}
