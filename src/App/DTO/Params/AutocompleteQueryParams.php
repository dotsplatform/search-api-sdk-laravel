<?php

/**
 * Description of AutocompleteQueryParams.php.
 *
 * @copyright Copyright (c) DOTSPLATFORM, LLC
 * @author    Yehor Herasymchuk <yehor@dotsplatform.com>
 */

namespace Dotsplatform\SearchApiSdk\DTO\Params;

use Dots\Data\DTO;

/**
 * POST accounts/{account}/autocomplete (JSON body). `types` ⊂ company/category/item (none = all), `limit` per group (max 20),
 * `final` = the customer finished the search (only then the request is logged). `q` 2–64 characters.
 * `withItemCategoryCounts` (needs `companyId`) adds every matching item's count per category.
 */
class AutocompleteQueryParams extends DTO
{
    protected string $q;

    protected ?string $cityId = null;

    protected ?string $companyId = null;

    // Only documents of these owners (the city page's open venues); sent in the POST body.
    protected ?array $companyIds = null;

    protected ?array $types = null;

    protected ?array $langs = null;

    protected ?array $statuses = null;

    protected ?string $provider = null;

    protected ?int $limit = null;

    protected ?string $source = null;

    protected ?string $userId = null;

    protected bool $final = false;

    protected bool $withItemCategoryCounts = false;

    public function getQ(): string
    {
        return $this->q;
    }

    public function isFinal(): bool
    {
        return $this->final;
    }

    public function toArray(): array
    {
        $data = parent::toArray();
        $data['final'] = (int) $this->final;
        unset($data['withItemCategoryCounts']);
        if ($this->withItemCategoryCounts) {
            $data['withItemCategoryCounts'] = 1;
        }

        return array_filter($data, fn ($value) => $value !== null && $value !== []);
    }
}
