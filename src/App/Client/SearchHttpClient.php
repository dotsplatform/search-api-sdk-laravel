<?php

/**
 * Description of SearchHttpClient.php.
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

class SearchHttpClient extends HttpClient implements SearchClient, SearchItemOwnersClient, SearchItemCategoriesClient, SearchDocumentCountsClient, SearchAutocompleteClient
{
    private const ACCOUNT_URL = '/api/v1/accounts/%s';

    private const ACCOUNT_DOCUMENTS_URL = '/api/v1/accounts/%s/documents';

    private const ACCOUNT_DOCUMENTS_COUNTS_URL = '/api/v1/accounts/%s/documents/counts';

    private const ACCOUNT_SEARCH_URL = '/api/v1/accounts/%s/search';

    private const ACCOUNT_AUTOCOMPLETE_URL = '/api/v1/accounts/%s/autocomplete';

    private const ACCOUNT_POPULAR_QUERIES_URL = '/api/v1/accounts/%s/popular-queries';

    private const COMPANY_URL = '/api/v1/companies/%s';

    private const ACCOUNT_COMPANY_ITEMS_SEARCH_URL = '/api/v1/accounts/%s/companies/%s/items/search';

    private const ACCOUNT_ITEM_OWNERS_SEARCH_URL = '/api/v1/accounts/%s/items/owners/search';

    private const ACCOUNT_COMPANY_ITEMS_CATEGORIES_SEARCH_URL = '/api/v1/accounts/%s/companies/%s/items/categories/search';

    public function storeDocuments(string $accountId, StoreSearchDocumentsParams $params): void
    {
        $this->put(sprintf(self::ACCOUNT_DOCUMENTS_URL, $accountId), [
            'json' => $params->toArray(),
        ]);
    }

    public function deleteDocuments(string $accountId, string $type, array $entityIds): void
    {
        $this->delete(sprintf(self::ACCOUNT_DOCUMENTS_URL, $accountId), [
            'json' => [
                'type' => $type,
                'entityIds' => $entityIds,
            ],
        ]);
    }

    public function purgeAccount(string $accountId): void
    {
        $this->delete(sprintf(self::ACCOUNT_URL, $accountId));
    }

    public function purgeCompany(string $companyId): void
    {
        $this->delete(sprintf(self::COMPANY_URL, $companyId));
    }

    public function searchCompanyItems(
        string $accountId,
        string $companyId,
        SearchDocumentsQueryParams $params,
    ): SearchDocumentsResult {
        return SearchDocumentsResult::fromArray(
            $this->get(sprintf(self::ACCOUNT_COMPANY_ITEMS_SEARCH_URL, $accountId, $companyId), [
                'query' => $params->toArray(),
            ]),
        );
    }

    public function searchAccountDocuments(string $accountId, SearchDocumentsQueryParams $params): SearchDocumentsResult
    {
        return SearchDocumentsResult::fromArray(
            $this->get(sprintf(self::ACCOUNT_SEARCH_URL, $accountId), [
                'query' => $params->toArray(),
            ]),
        );
    }

    public function searchAccountItemOwners(string $accountId, SearchItemOwnersQueryParams $params): SearchItemOwnersResult
    {
        return SearchItemOwnersResult::fromArray(
            $this->get(sprintf(self::ACCOUNT_ITEM_OWNERS_SEARCH_URL, $accountId), [
                'query' => $params->toArray(),
            ]),
        );
    }

    public function searchCompanyItemCategories(
        string $accountId,
        string $companyId,
        SearchItemCategoriesQueryParams $params,
    ): SearchItemCategoriesResult {
        return SearchItemCategoriesResult::fromArray(
            $this->get(sprintf(self::ACCOUNT_COMPANY_ITEMS_CATEGORIES_SEARCH_URL, $accountId, $companyId), [
                'query' => $params->toArray(),
            ]),
        );
    }

    public function countAccountDocuments(string $accountId, ?string $lang = null): SearchDocumentCountsResult
    {
        $query = [];
        if ($lang !== null) {
            $query['lang'] = $lang;
        }

        return SearchDocumentCountsResult::fromArray(
            $this->get(sprintf(self::ACCOUNT_DOCUMENTS_COUNTS_URL, $accountId), [
                'query' => $query,
            ]),
        );
    }

    public function autocomplete(string $accountId, AutocompleteQueryParams $params): AutocompleteResult
    {
        return AutocompleteResult::fromArray(
            // POST: the open venues list (companyIds) can hold hundreds of ids.
            $this->post(sprintf(self::ACCOUNT_AUTOCOMPLETE_URL, $accountId), [
                'json' => $params->toArray(),
            ]),
        );
    }

    public function getPopularQueries(string $accountId, PopularQueriesQueryParams $params): PopularQueriesResult
    {
        return PopularQueriesResult::fromArray(
            $this->get(sprintf(self::ACCOUNT_POPULAR_QUERIES_URL, $accountId), [
                'query' => $params->toArray(),
            ]),
        );
    }
}
