<?php

/**
 * Description of SearchDocumentCountsResultTest.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Tests;

use Dotsplatform\SearchApiSdk\DTO\Response\SearchDocumentCountsResult;
use Dotsplatform\SearchApiSdk\Entities\SearchDocumentType;
use PHPUnit\Framework\TestCase;

class SearchDocumentCountsResultTest extends TestCase
{
    public function testCountsAreReturnedPerType(): void
    {
        $result = SearchDocumentCountsResult::fromArray([
            'provider' => 'meilisearch',
            'counts' => [SearchDocumentType::COMPANY => 3, SearchDocumentType::ITEM => 120],
        ]);

        $this->assertSame('meilisearch', $result->getProvider());
        $this->assertSame(3, $result->getCount(SearchDocumentType::COMPANY));
        $this->assertSame(120, $result->getCount(SearchDocumentType::ITEM));
    }

    public function testMissingTypeHasNoDocuments(): void
    {
        $result = SearchDocumentCountsResult::fromArray(['provider' => 'meilisearch', 'counts' => []]);

        $this->assertSame(0, $result->getCount(SearchDocumentType::ADDRESS));
    }

    public function testNonNumberCountsAreIgnored(): void
    {
        $result = SearchDocumentCountsResult::fromArray(['counts' => ['item' => 'many', 'company' => 2]]);

        $this->assertSame(['company' => 2], $result->getCounts());
    }
}
