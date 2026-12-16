<?php

/**
 * Description of SearchAutocompleteClient.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\Client;

use Dotsplatform\SearchApiSdk\DTO\Params\AutocompleteQueryParams;
use Dotsplatform\SearchApiSdk\DTO\Params\PopularQueriesQueryParams;
use Dotsplatform\SearchApiSdk\DTO\Response\AutocompleteResult;
use Dotsplatform\SearchApiSdk\DTO\Response\PopularQueriesResult;

interface SearchAutocompleteClient
{
    public function autocomplete(string $accountId, AutocompleteQueryParams $params): AutocompleteResult;

    public function getPopularQueries(string $accountId, PopularQueriesQueryParams $params): PopularQueriesResult;
}
