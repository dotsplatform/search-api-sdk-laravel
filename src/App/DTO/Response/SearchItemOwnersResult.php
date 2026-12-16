<?php

/**
 * Description of SearchItemOwnersResult.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Eduard Danylov <eduard.danylov@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\DTO\Response;

use Dots\Data\DTO;

class SearchItemOwnersResult extends DTO
{
    /** @var array<mixed> raw owner ids as returned by the service */
    protected array $ownerIds = [];

    /** @var array<mixed> raw owner ids as returned by the service */
    protected array $typoOwnerIds = [];

    /**
     * @return string[] company ids or shared Menu ids with an exactly matching item, ascending
     */
    public function getOwnerIds(): array
    {
        return $this->filterStringIds($this->ownerIds);
    }

    /**
     * @return string[] company ids or shared Menu ids whose items match only with a typo, ascending
     */
    public function getTypoOwnerIds(): array
    {
        return $this->filterStringIds($this->typoOwnerIds);
    }

    /**
     * @param array<mixed> $rawIds
     * @return string[]
     */
    private function filterStringIds(array $rawIds): array
    {
        $ids = [];
        foreach ($rawIds as $rawId) {
            if (! is_string($rawId)) {
                continue;
            }

            $ids[] = $rawId;
        }

        return $ids;
    }
}
