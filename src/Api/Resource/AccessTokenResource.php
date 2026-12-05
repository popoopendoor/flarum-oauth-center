<?php

/*
 * This file is part of foskym/flarum-oauth-center.
 *
 * Copyright (c) 2023 FoskyM.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace FoskyM\OAuthCenter\Api\Resource;

use Flarum\Api\Context;
use Flarum\Api\Endpoint;
use Flarum\Api\Resource\AbstractDatabaseResource;
use Flarum\Api\Schema;
use FoskyM\OAuthCenter\Models\AccessToken;
use FoskyM\OAuthCenter\Models\AuthorizationCode;
use FoskyM\OAuthCenter\Models\RefreshToken;
use Laminas\Diactoros\Response\EmptyResponse;

/**
 * @extends AbstractDatabaseResource<AccessToken>
 */
class AccessTokenResource extends AbstractDatabaseResource
{
    public function type(): string
    {
        return 'oauth-tokens';
    }

    public function model(): string
    {
        return AccessToken::class;
    }

    public function create(object $model, \Tobyz\JsonApiServer\Context $context): object
    {
        if ($existing = AccessToken::query()->where('access_token', $model->access_token)->first()) {
            return $existing;
        }

        return parent::create($model, $context);
    }

    public function endpoints(): array
    {
        return [
            Endpoint\Create::make()
                ->admin(),
            Endpoint\Endpoint::make('delete.expired')
                ->route('DELETE', '/expired')
                ->admin()
                ->action(function () {
                    $now = date('Y-m-d H:i:s');
                    AccessToken::query()->where('expires', '<', $now)->delete();
                    RefreshToken::query()->where('expires', '<', $now)->delete();
                    AuthorizationCode::query()->where('expires', '<', $now)->delete();

                    return null;
                })
                ->response(fn () => new EmptyResponse(204)),
        ];
    }

    public function fields(): array
    {
        return [
            Schema\Str::make('access_token')
                ->property('access_token')
                ->requiredOnCreate()
                ->writable(),
            Schema\Str::make('client_id')
                ->property('client_id')
                ->requiredOnCreate()
                ->writable(),
            Schema\Attribute::make('user_id')
                ->property('user_id')
                ->requiredOnCreate()
                ->writable(),
            Schema\Attribute::make('expires')
                ->property('expires')
                ->writable()
                ->default(fn () => date('Y-m-d H:i:s', time() + 3600 * 24))
                ->set(function (AccessToken $token, mixed $value) {
                    $timestamp = is_string($value) || is_numeric($value) ? strtotime((string) $value) : false;
                    $token->expires = date('Y-m-d H:i:s', $timestamp ?: time() + 3600 * 24);
                }),
            Schema\Str::make('scope')
                ->property('scope')
                ->requiredOnCreate()
                ->writable(),
        ];
    }
}
