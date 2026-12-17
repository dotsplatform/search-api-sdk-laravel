<?php

/**
 * Description of AutocompleteResultTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Tests;

use Dotsplatform\SearchApiSdk\DTO\Response\AutocompleteResult;
use Dotsplatform\SearchApiSdk\DTO\Response\PopularQueriesResult;
use PHPUnit\Framework\TestCase;

class AutocompleteResultTest extends TestCase
{
    public function testGroupsAreReadByType(): void
    {
        $result = AutocompleteResult::fromArray([
            'groups' => [
                'company' => ['documents' => [['id' => 'c1', 'type' => 'company', 'score' => 0.9]], 'total' => 3],
                'item' => ['documents' => [['id' => 'i1', 'type' => 'item'], ['id' => 'i2', 'type' => 'item']], 'total' => 40],
            ],
            'suggestions' => ['піца пепероні', 7, null],
            'respondedProvider' => 'meilisearch',
        ]);

        $this->assertSame(['c1'], $result->getCompanies()->getIds());
        $this->assertSame(3, $result->getCompanies()->getTotal());
        $this->assertSame(['i1', 'i2'], $result->getItems()->getIds());
        $this->assertSame(40, $result->getItems()->getTotal());
        $this->assertSame([], $result->getCategories()->getIds());
        $this->assertSame(0, $result->getCategories()->getTotal());
        $this->assertSame(['піца пепероні'], $result->getSuggestions());
        $this->assertSame('meilisearch', $result->getRespondedProvider());
    }

    public function testItemCategoryCountsSkipMalformedEntries(): void
    {
        $result = AutocompleteResult::fromArray([
            'itemCategoryCounts' => ['cat-1' => 12, 'cat-2' => 'x', 15 => 3],
        ]);

        $this->assertSame(['cat-1' => 12, '15' => 3], $result->getItemCategoryCounts());
        $this->assertSame([], AutocompleteResult::fromArray([])->getItemCategoryCounts());
    }

    public function testMalformedGroupIsEmpty(): void
    {
        $result = AutocompleteResult::fromArray(['groups' => ['item' => 'broken']]);

        $this->assertSame([], $result->getItems()->getIds());
    }

    public function testPopularQueriesSkipMalformedRows(): void
    {
        $result = PopularQueriesResult::fromArray([
            'queries' => [['query' => 'піца', 'count' => 5], ['count' => 3], 'x', ['query' => 'суші']],
        ]);

        $queries = $result->getQueries();
        $this->assertCount(2, $queries);
        $this->assertSame('піца', $queries[0]->getQuery());
        $this->assertSame(5, $queries[0]->getCount());
        $this->assertSame(0, $queries[1]->getCount());
    }
}
