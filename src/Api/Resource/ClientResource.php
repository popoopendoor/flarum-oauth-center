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
use FoskyM\OAuthCenter\Models\Client;

/**
 * @extends AbstractDatabaseResource<Client>
 */
class ClientResource extends AbstractDatabaseResource
{
    public function type(): string
    {
        return 'oauth-clients';
    }

    public function model(): string
    {
        return Client::class;
    }

    public function find(string $id, \Tobyz\JsonApiServer\Context $context): ?object
    {
        if ($context instanceof Context && $context->showing(self::class)) {
            return Client::query()->where('client_id', $id)->first();
        }

        return Client::query()->find($id);
    }

    public function newModel(\Tobyz\JsonApiServer\Context $context): object
    {
        /** @var Client $client */
        $client = parent::newModel($context);

        if ($context instanceof Context && $context->creating(self::class)) {
            $client->user_id = (string) $context->getActor()->id;
        }

        return $client;
    }

    public function create(object $model, \Tobyz\JsonApiServer\Context $context): object
    {
        if ($existing = Client::query()->where('client_id', $model->client_id)->first()) {
            return $existing;
        }

        return parent::create($model, $context);
    }

    public function endpoints(): array
    {
        return [
            Endpoint\Index::make()
                ->admin(),
            Endpoint\Show::make()
                ->authenticated()
                ->visible(fn (Client $client, Context $context) => $context->getActor()->hasPermission('foskym-oauth-center.use-oauth')),
            Endpoint\Create::make()
                ->admin(),
            Endpoint\Update::make()
                ->admin(),
            Endpoint\Delete::make()
                ->admin(),
        ];
    }

    public function fields(): array
    {
        return [
            Schema\Str::make('client_id')
                ->property('client_id')
                ->requiredOnCreate()
                ->writable(),
            Schema\Str::make('client_secret')
                ->property('client_secret')
                ->nullable()
                ->writable()
                ->visible(fn (Client $client, Context $context) => ! $context->showing(self::class) && $context->getActor()->isAdmin()),
            Schema\Str::make('redirect_uri')
                ->property('redirect_uri')
                ->nullable()
                ->writable(),
            Schema\Str::make('grant_types')
                ->property('grant_types')
                ->nullable()
                ->writable()
                ->set(function (Client $client, ?string $value) {
                    $client->grant_types = $value === '' ? null : $value;
                }),
            Schema\Str::make('scope')
                ->property('scope')
                ->nullable()
                ->writable()
                ->set(function (Client $client, ?string $value) {
                    $client->scope = $value === '' ? null : $value;
                }),
            Schema\Attribute::make('user_id')
                ->property('user_id')
                ->nullable()
                ->visible(fn (Client $client, Context $context) => ! $context->showing(self::class) && $context->getActor()->isAdmin()),
            Schema\Str::make('client_name')
                ->property('client_name')
                ->nullable()
                ->writable(),
            Schema\Str::make('client_icon')
                ->property('client_icon')
                ->nullable()
                ->writable(),
            Schema\Str::make('client_desc')
                ->property('client_desc')
                ->nullable()
                ->writable(),
            Schema\Str::make('client_home')
                ->property('client_home')
                ->nullable()
                ->writable(),
        ];
    }
}
