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
use Flarum\Api\Sort\SortColumn;
use Flarum\Settings\SettingsRepositoryInterface;
use FoskyM\OAuthCenter\Api\Endpoint\ListRecordsEndpoint;
use FoskyM\OAuthCenter\Models\Record;
use Illuminate\Database\Eloquent\Builder;
use Laminas\Diactoros\Response\EmptyResponse;

/**
 * @extends AbstractDatabaseResource<Record>
 */
class RecordResource extends AbstractDatabaseResource
{
    public function __construct(
        protected SettingsRepositoryInterface $settings
    ) {
    }

    public function type(): string
    {
        return 'oauth-records';
    }

    public function model(): string
    {
        return Record::class;
    }

    public function scope(Builder $query, \Tobyz\JsonApiServer\Context $context): void
    {
        if (! $context instanceof Context) {
            return;
        }

        $actor = $context->getActor();

        if ($context->listing(self::class) || ! $actor->isAdmin()) {
            $query->where('user_id', $actor->id);
        }
    }

    public function endpoints(): array
    {
        return [
            ListRecordsEndpoint::make()
                ->authenticated()
                ->defaultSort('-authorized_at')
                ->eagerLoad(['client'])
                ->paginate(10, 50),
            Endpoint\Endpoint::make('delete.all')
                ->route('DELETE', '/all')
                ->admin()
                ->action(function () {
                    Record::query()->where('user_id', '!=', 0)->delete();

                    return null;
                })
                ->response(fn () => new EmptyResponse(204)),
            Endpoint\Endpoint::make('delete.user')
                ->route('DELETE', '/user')
                ->authenticated()
                ->action(function (Context $context) {
                    $actor = $context->getActor();

                    if ((bool) $this->settings->get('foskym-oauth-center.allow_delete_records')) {
                        Record::query()->where('user_id', $actor->id)->delete();
                    }

                    return null;
                })
                ->response(fn () => new EmptyResponse(204)),
            Endpoint\Delete::make()
                ->authenticated()
                ->visible(function (Record $record, Context $context) {
                    $actor = $context->getActor();

                    if (! (bool) $this->settings->get('foskym-oauth-center.allow_delete_records')) {
                        return false;
                    }

                    return $actor->isAdmin() || (string) $record->user_id === (string) $actor->id;
                }),
        ];
    }

    public function fields(): array
    {
        return [
            Schema\Arr::make('client')
                ->get(function (Record $record) {
                    $client = $record->client;

                    if (! $client) {
                        return [
                            'client_name' => '',
                            'client_icon' => '',
                            'client_desc' => '',
                            'client_home' => '',
                        ];
                    }

                    return [
                        'id' => $client->id,
                        'client_name' => $client->client_name,
                        'client_icon' => $client->client_icon,
                        'client_desc' => $client->client_desc,
                        'client_home' => $client->client_home,
                    ];
                }),
            Schema\Attribute::make('user_id')
                ->property('user_id'),
            Schema\Attribute::make('authorized_at')
                ->property('authorized_at'),
        ];
    }

    public function sorts(): array
    {
        return [
            SortColumn::make('authorized_at'),
        ];
    }
}
