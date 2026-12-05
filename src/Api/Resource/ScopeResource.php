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
use FoskyM\OAuthCenter\Models\Scope;
use Illuminate\Database\Eloquent\Builder;

/**
 * @extends AbstractDatabaseResource<Scope>
 */
class ScopeResource extends AbstractDatabaseResource
{
    public function type(): string
    {
        return 'oauth-scopes';
    }

    public function model(): string
    {
        return Scope::class;
    }

    public function scope(Builder $query, \Tobyz\JsonApiServer\Context $context): void
    {
        if (! $context instanceof Context) {
            return;
        }

        $actor = $context->getActor();

        if (! $actor->isAdmin() && ! $actor->hasPermission('foskym-oauth-center.use-oauth')) {
            $query->whereRaw('1 = 0');
        }
    }

    public function newModel(\Tobyz\JsonApiServer\Context $context): object
    {
        /** @var Scope $scope */
        $scope = parent::newModel($context);

        if ($context instanceof Context && $context->creating(self::class)) {
            $scope->resource_path = '';
            $scope->method = 'GET';
            $scope->is_default = 0;
        }

        return $scope;
    }

    public function endpoints(): array
    {
        return [
            Endpoint\Index::make()
                ->authenticated(),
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
            Schema\Str::make('scope')
                ->property('scope')
                ->requiredOnCreate()
                ->writable(),
            Schema\Str::make('resource_path')
                ->property('resource_path')
                ->nullable()
                ->writable()
                ->visible(fn (Scope $scope, Context $context) => $context->getActor()->isAdmin())
                ->set(function (Scope $scope, ?string $value) {
                    $scope->resource_path = $value ?? '';
                }),
            Schema\Str::make('method')
                ->property('method')
                ->nullable()
                ->writable()
                ->visible(fn (Scope $scope, Context $context) => $context->getActor()->isAdmin())
                ->set(function (Scope $scope, ?string $value) {
                    $scope->method = $value ?: 'GET';
                }),
            Schema\Str::make('visible_fields')
                ->property('visible_fields')
                ->nullable()
                ->writable()
                ->visible(fn (Scope $scope, Context $context) => $context->getActor()->isAdmin()),
            Schema\Attribute::make('is_default')
                ->property('is_default')
                ->nullable()
                ->writable()
                ->get(fn (Scope $scope) => (int) (bool) $scope->is_default)
                ->set(function (Scope $scope, mixed $value) {
                    $scope->is_default = ($value === '' || $value === null) ? 0 : (int) (bool) $value;
                }),
            Schema\Str::make('scope_name')
                ->property('scope_name')
                ->nullable()
                ->writable(),
            Schema\Str::make('scope_icon')
                ->property('scope_icon')
                ->nullable()
                ->writable(),
            Schema\Str::make('scope_desc')
                ->property('scope_desc')
                ->nullable()
                ->writable(),
        ];
    }
}
