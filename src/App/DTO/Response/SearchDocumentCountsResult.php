<?php

/**
 * Description of SearchDocumentCountsResult.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\DTO\Response;

use Dots\Data\DTO;

class SearchDocumentCountsResult extends DTO
{
    protected string $provider = '';

    protected array $counts = [];

    public function getProvider(): string
    {
        return $this->provider;
    }

    /**
     * @return array<string, int> documents per type
     */
    public function getCounts(): array
    {
        $counts = [];
        foreach ($this->counts as $type => $documentsCount) {
            if (! is_int($documentsCount)) {
                continue;
            }

            $counts[(string) $type] = $documentsCount;
        }

        return $counts;
    }

    /**
     * @param string $type one of SearchDocumentType
     */
    public function getCount(string $type): int
    {
        $counts = $this->getCounts();
        if (! isset($counts[$type])) {
            return 0;
        }

        return $counts[$type];
    }
}
