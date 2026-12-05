<?php

/*
 * This file is part of foskym/flarum-oauth-center.
 *
 * Copyright (c) 2023 FoskyM.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */
namespace FoskyM\OAuthCenter\Controllers;

use Flarum\Http\RequestUtil;
use Flarum\Settings\SettingsRepositoryInterface;
use Laminas\Diactoros\Response\JsonResponse;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

class ApiUserController implements RequestHandlerInterface
{
    protected $settings;

    public function __construct(SettingsRepositoryInterface $settings)
    {
        $this->settings = $settings;
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $actor = RequestUtil::getActor($request);
        $attributes = $actor->toArray();

        $data = [
            'id' => $attributes['id'] ?? null,
            'username' => $attributes['username'] ?? null,
            'nickname' => $attributes['nickname'] ?? null,
            'avatar_url' => $attributes['avatar_url'] ?? null,
            'email' => $attributes['email'] ?? null,
            'is_email_confirmed' => $attributes['is_email_confirmed'] ?? false,
            'joined_at' => $attributes['joined_at'] ?? null,
            'last_seen_at' => $attributes['last_seen_at'] ?? null,
            'discussion_count' => $attributes['discussion_count'] ?? 0,
            'comment_count' => $attributes['comment_count'] ?? 0,
        ];

        return new JsonResponse($data);
    }
}
