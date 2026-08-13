<?php

declare(strict_types=1);

namespace App\Component\Tariff\Application\Query;

use App\Component\Common\Application\Pagination\PaginatedResult;
use App\Component\Tariff\Application\DTO\TariffCodeDto;
use App\Component\Tariff\Application\Port\TariffCodeRepository;

readonly class ListTariffCodes
{
    public function __construct(private TariffCodeRepository $tariffCodeRepository) {}

    /** @return PaginatedResult<TariffCodeDto> */
    public function execute(
        ?string $search,
        ?int $perPage,
        ?int $page,
    ): PaginatedResult {
        return $this->tariffCodeRepository->list(
            search: $search,
            perPage: $perPage,
            page: $page,
        );
    }
}
