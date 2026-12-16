<?php

/**
 * Description of SearchDocumentCountsClient.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\Client;

use Dotsplatform\SearchApiSdk\DTO\Response\SearchDocumentCountsResult;

interface SearchDocumentCountsClient
{
    /**
     * Documents of the account per type, as the service's search provider holds them.
     *
     * @param string|null $lang only documents in this language; null counts every language
     */
    public function countAccountDocuments(string $accountId, ?string $lang = null): SearchDocumentCountsResult;
}
