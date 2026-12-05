<?php

/*
 * This file is part of foskym/flarum-oauth-center.
 *
 * Copyright (c) 2023 FoskyM.
 *
 * For the full copyright and license information, please view the LICENSE.md
 * file that was distributed with this source code.
 */

namespace FoskyM\OAuthCenter\Api\Endpoint;

use Flarum\Api\Context;
use Flarum\Api\Endpoint\Index;

class ListRecordsEndpoint extends Index
{
    public function setUp(): void
    {
        parent::setUp();

        $this->extractOffset(function (\Tobyz\JsonApiServer\Context $context, array $defaultExtracts): int {
            $page = $context->queryParam('page');

            if (is_scalar($page)) {
                $limit = $defaultExtracts['limit'] ?? 10;

                return max(0, (int) $page) * $limit;
            }

            return $defaultExtracts['offset'];
        });
    }

    protected function wantsTotal(Context $context): bool
    {
        $page = $context->queryParam('page');

        if (! is_array($page)) {
            return true;
        }

        return parent::wantsTotal($context);
    }
}
