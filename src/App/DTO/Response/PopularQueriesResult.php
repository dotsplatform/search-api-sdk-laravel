<?php

/**
 * Description of PopularQueriesResult.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\DTO\Response;

use Dots\Data\DTO;

class PopularQueriesResult extends DTO
{
    protected array $queries = [];

    /**
     * @return PopularQuery[] most customers first
     */
    public function getQueries(): array
    {
        $popularQueries = [];
        foreach ($this->queries as $row) {
            if (! is_array($row) || ! is_string($row['query'] ?? null)) {
                continue;
            }
            $popularQueries[] = PopularQuery::fromArray([
                'query' => $row['query'],
                'count' => is_int($row['count'] ?? null) ? $row['count'] : 0,
            ]);
        }

        return $popularQueries;
    }
}
