<?php

/**
 * Description of SuccessSearchStubClient.php.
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

class SuccessSearchStubClient implements SearchClient, SearchItemOwnersClient, SearchItemCategoriesClient, SearchDocumentCountsClient, SearchAutocompleteClient
{
    public function storeDocuments(string $accountId, StoreSearchDocumentsParams $params): void
    {
    }

    public function deleteDocuments(string $accountId, string $type, array $entityIds): void
    {
    }

    public function purgeAccount(string $accountId): void
    {
    }

    public function purgeCompany(string $companyId): void
    {
    }

    public function searchCompanyItems(
        string $accountId,
        string $companyId,
        SearchDocumentsQueryParams $params,
    ): SearchDocumentsResult {
        return $this->makeEmptyResult($params);
    }

    public function searchAccountDocuments(string $accountId, SearchDocumentsQueryParams $params): SearchDocumentsResult
    {
        return $this->makeEmptyResult($params);
    }

    public function searchAccountItemOwners(string $accountId, SearchItemOwnersQueryParams $params): SearchItemOwnersResult
    {
        return SearchItemOwnersResult::fromArray(['ownerIds' => []]);
    }

    public function searchCompanyItemCategories(
        string $accountId,
        string $companyId,
        SearchItemCategoriesQueryParams $params,
    ): SearchItemCategoriesResult {
        return SearchItemCategoriesResult::fromArray([]);
    }

    private function makeEmptyResult(SearchDocumentsQueryParams $params): SearchDocumentsResult
    {
        return SearchDocumentsResult::fromArray([
            'documents' => [],
            'total' => 0,
            'limit' => $params->getLimit() ?? 0,
            'offset' => $params->getOffset() ?? 0,
        ]);
    }

    public function countAccountDocuments(string $accountId, ?string $lang = null): SearchDocumentCountsResult
    {
        return SearchDocumentCountsResult::fromArray(['provider' => 'stub', 'counts' => []]);
    }

    public function autocomplete(string $accountId, AutocompleteQueryParams $params): AutocompleteResult
    {
        return AutocompleteResult::fromArray(['groups' => [], 'suggestions' => [], 'respondedProvider' => 'stub']);
    }

    public function getPopularQueries(string $accountId, PopularQueriesQueryParams $params): PopularQueriesResult
    {
        return PopularQueriesResult::fromArray(['queries' => []]);
    }
}
