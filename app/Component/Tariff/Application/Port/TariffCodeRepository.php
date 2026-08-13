<?php

declare(strict_types=1);

namespace App\Component\Tariff\Application\Port;

use App\Component\Common\Application\Pagination\PaginatedResult;
use App\Component\Tariff\Application\DTO\TariffCodeDto;

interface TariffCodeRepository
{
    /** @return PaginatedResult<TariffCodeDto> */
    public function list(
        ?string $search,
        ?int $perPage,
        ?int $page,
    ): PaginatedResult;

    public function findByCode(string $code): ?TariffCodeDto;
}
