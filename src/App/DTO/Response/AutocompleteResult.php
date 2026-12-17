<?php

/**
 * Description of AutocompleteResult.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\DTO\Response;

use Dots\Data\DTO;
use Dotsplatform\SearchApiSdk\Entities\SearchDocumentType;

class AutocompleteResult extends DTO
{
    /**
     * @var array<string, array{documents?: array, total?: int}> document type => that type's hits
     */
    protected array $groups = [];

    protected array $suggestions = [];

    protected string $respondedProvider = '';

    /**
     * category id => matching items in the company; only when asked with `withItemCategoryCounts`
     */
    protected array $itemCategoryCounts = [];

    /**
     * A group that was not asked for, or is missing in the answer, is an empty result.
     */
    public function getGroup(string $type): SearchDocumentsResult
    {
        $group = $this->groups[$type] ?? null;
        if (! is_array($group)) {
            return SearchDocumentsResult::fromArray([]);
        }

        return SearchDocumentsResult::fromArray([
            'documents' => is_array($group['documents'] ?? null) ? $group['documents'] : [],
            'total' => is_int($group['total'] ?? null) ? $group['total'] : 0,
        ]);
    }

    public function getCompanies(): SearchDocumentsResult
    {
        return $this->getGroup(SearchDocumentType::COMPANY);
    }

    public function getCategories(): SearchDocumentsResult
    {
        return $this->getGroup(SearchDocumentType::CATEGORY);
    }

    public function getItems(): SearchDocumentsResult
    {
        return $this->getGroup(SearchDocumentType::ITEM);
    }

    /**
     * @return string[]
     */
    public function getSuggestions(): array
    {
        $suggestions = [];
        foreach ($this->suggestions as $suggestion) {
            if (! is_string($suggestion)) {
                continue;
            }
            $suggestions[] = $suggestion;
        }

        return $suggestions;
    }

    public function getRespondedProvider(): string
    {
        return $this->respondedProvider;
    }

    /**
     * @return array<string, int> category id => every matching item in it (not only the returned ones)
     */
    public function getItemCategoryCounts(): array
    {
        return $this->filterItemCounts($this->itemCategoryCounts);
    }

    /**
     * @param array<mixed> $rawItemCounts
     * @return array<string, int> category id => matching items; malformed entries are skipped
     */
    private function filterItemCounts(array $rawItemCounts): array
    {
        $itemCounts = [];
        foreach ($rawItemCounts as $categoryId => $itemCount) {
            if (! is_int($itemCount)) {
                continue;
            }

            $itemCounts[(string) $categoryId] = $itemCount;
        }

        return $itemCounts;
    }
}
