<?php

/**
 * Description of PopularQuery.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\DTO\Response;

use Dots\Data\DTO;

class PopularQuery extends DTO
{
    protected string $query = '';

    // How many different customers finished this search in the last 7 days.
    protected int $count = 0;

    public function getQuery(): string
    {
        return $this->query;
    }

    public function getCount(): int
    {
        return $this->count;
    }
}
