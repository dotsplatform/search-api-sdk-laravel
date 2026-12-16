<?php

/**
 * Description of FailSearchStubClient.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Bogdan Mamontov <bohdan.mamontov@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\Client;

use Dotsplatform\SearchApiSdk\DTO\Params\AutocompleteQueryParams;
use Dotsplatform\SearchApiSdk\DTO\Params\PopularQueriesQueryParams;
use Dotsplatform\SearchApiSdk\DTO\Params\SearchDocumentsQueryParams;
use Dotsplatform\SearchApiSdk\DTO\Params\SearchItemCategoriesQueryParams;
use Dotsplatform\SearchApiSdk\DTO\Params\SearchItemOwnersQueryParams;
use Dotsplatform\SearchApiSdk\DTO\Params\StoreSearchDocumentsParams;
use Dotsplatform\SearchApiSdk\DTO\Response\AutocompleteResult;
use Dotsplatform\SearchApiSdk\DTO\Response\PopularQueriesResult;
use Dotsplatform\SearchApiSdk\DTO\Response\SearchDocumentCountsResult;
use Dotsplatform\SearchApiSdk\DTO\Response\SearchDocumentsResult;
use Dotsplatform\SearchApiSdk\DTO\Response\SearchItemCategoriesResult;
use Dotsplatform\SearchApiSdk\DTO\Response\SearchItemOwnersResult;
use Dotsplatform\SearchApiSdk\Exceptions\SearchApiException;

class FailSearchStubClient implements SearchClient, SearchItemOwnersClient, SearchItemCategoriesClient, SearchDocumentCountsClient, SearchAutocompleteClient
{
    public function storeDocuments(string $accountId, StoreSearchDocumentsParams $params): void
    {
        $this->fail();
    }

    public function deleteDocuments(string $accountId, string $type, array $entityIds): void
    {
        $this->fail();
    }

    public function purgeAccount(string $accountId): void
    {
        $this->fail();
    }

    public function purgeCompany(string $companyId): void
    {
        $this->fail();
    }

    public function searchCompanyItems(
        string $accountId,
        string $companyId,
        SearchDocumentsQueryParams $params,
    ): SearchDocumentsResult {
        $this->fail();
    }

    public function searchAccountDocuments(string $accountId, SearchDocumentsQueryParams $params): SearchDocumentsResult
    {
        $this->fail();
    }

    public function searchAccountItemOwners(string $accountId, SearchItemOwnersQueryParams $params): SearchItemOwnersResult
    {
        $this->fail();
    }

    public function searchCompanyItemCategories(
        string $accountId,
        string $companyId,
        SearchItemCategoriesQueryParams $params,
    ): SearchItemCategoriesResult {
        $this->fail();
    }

    public function countAccountDocuments(string $accountId, ?string $lang = null): SearchDocumentCountsResult
    {
        $this->fail();
    }

    private function fail(): never
    {
        throw new SearchApiException([], 'Search API request failed');
    }

    public function autocomplete(string $accountId, AutocompleteQueryParams $params): AutocompleteResult
    {
        $this->fail();
    }

    public function getPopularQueries(string $accountId, PopularQueriesQueryParams $params): PopularQueriesResult
    {
        $this->fail();
    }
}
