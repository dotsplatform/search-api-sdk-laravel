<?php

/**
 * Description of AutocompleteQueryParamsTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Tests;

use Dotsplatform\SearchApiSdk\DTO\Params\AutocompleteQueryParams;
use Dotsplatform\SearchApiSdk\DTO\Params\PopularQueriesQueryParams;
use PHPUnit\Framework\TestCase;

class AutocompleteQueryParamsTest extends TestCase
{
    public function testEmptyParamsAreLeftOutAndFinalIsSentAsNumber(): void
    {
        $params = AutocompleteQueryParams::fromArray([
            'q' => 'піц',
            'cityId' => 'city-1',
            'types' => [],
            'limit' => 8,
        ]);

        $this->assertSame(['q' => 'піц', 'cityId' => 'city-1', 'limit' => 8, 'final' => 0], $params->toArray());
    }

    public function testFinalSearch(): void
    {
        $params = AutocompleteQueryParams::fromArray(['q' => 'піца', 'final' => true, 'types' => ['item']]);

        $this->assertTrue($params->isFinal());
        $this->assertSame(['q' => 'піца', 'types' => ['item'], 'final' => 1], $params->toArray());
    }

    public function testItemCategoryCountsFlagIsSentOnlyWhenAsked(): void
    {
        $asked = AutocompleteQueryParams::fromArray(['q' => 'молоко', 'companyId' => 'c1', 'withItemCategoryCounts' => true]);
        $notAsked = AutocompleteQueryParams::fromArray(['q' => 'молоко', 'companyId' => 'c1']);

        $this->assertSame(1, $asked->toArray()['withItemCategoryCounts']);
        $this->assertArrayNotHasKey('withItemCategoryCounts', $notAsked->toArray());
    }

    public function testCompanyIdsAreSent(): void
    {
        $params = AutocompleteQueryParams::fromArray(['q' => 'кока', 'cityId' => 'city-1', 'companyIds' => ['c1', 'c2']]);

        $this->assertSame(['c1', 'c2'], $params->toArray()['companyIds']);
    }

    public function testPopularQueriesParamsKeepOnlyTheScope(): void
    {
        $params = PopularQueriesQueryParams::fromArray(['companyId' => 'company-1']);

        $this->assertSame(['companyId' => 'company-1'], $params->toArray());
    }
}
