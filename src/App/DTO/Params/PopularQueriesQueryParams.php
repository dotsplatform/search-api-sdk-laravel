<?php

/**
 * Description of PopularQueriesQueryParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\DTO\Params;

use Dots\Data\DTO;

/**
 * GET accounts/{account}/popular-queries. Scope: companyId; else cityId (city page searches); else the account.
 */
class PopularQueriesQueryParams extends DTO
{
    protected ?string $cityId = null;

    protected ?string $companyId = null;

    protected ?int $limit = null;

    public function toArray(): array
    {
        $data = parent::toArray();

        return array_filter($data, fn ($value) => $value !== null);
    }
}
