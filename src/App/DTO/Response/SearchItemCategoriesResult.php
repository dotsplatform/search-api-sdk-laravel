<?php

/**
 * Description of SearchItemCategoriesResult.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\DTO\Response;

use Dots\Data\DTO;

class SearchItemCategoriesResult extends DTO
{
    /** @var array<mixed> raw category ids as returned by the service */
    protected array $categoryIds = [];

    protected ?string $respondedProvider = null;

    /** @var array<mixed> category id => matching items, as returned by the service (since search PR #19) */
    protected array $itemCounts = [];

    /**
     * @return string[] category ids, ascending
     */
    public function getCategoryIds(): array
    {
        $categoryIds = [];
        foreach ($this->categoryIds as $categoryId) {
            if (! is_string($categoryId)) {
                continue;
            }

            $categoryIds[] = $categoryId;
        }

        return $categoryIds;
    }

    public function getRespondedProvider(): ?string
    {
        return $this->respondedProvider;
    }

    /**
     * @return array<string, int> category id => matching items
     */
    public function getItemCounts(): array
    {
        return $this->filterItemCounts($this->itemCounts);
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
