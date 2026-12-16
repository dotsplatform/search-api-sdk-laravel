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
 * GET accounts/{account}/autocomplete. `types` ⊂ company/category/item (none = all), `limit` per group (max 20),
 * `final` = the customer finished the search (only then the request is logged). `q` 2–64 characters.
 */
class AutocompleteQueryParams extends DTO
{
    protected string $q;

    protected ?string $cityId = null;

    protected ?string $companyId = null;

    protected ?array $types = null;

    protected ?array $langs = null;

    protected ?array $statuses = null;

    protected ?string $provider = null;

    protected ?int $limit = null;

    protected ?string $source = null;

    protected ?string $userId = null;

    protected bool $final = false;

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

        return array_filter($data, fn ($value) => $value !== null && $value !== []);
    }
}
