<?php

declare(strict_types=1);

namespace App\Component\Tariff\Application\Query;

use App\Component\Tariff\Application\DTO\TariffCodeDto;
use App\Component\Tariff\Application\Port\TariffCodeRepository;

readonly class FindTariffCode
{
    public function __construct(private TariffCodeRepository $tariffCodeRepository) {}

    public function execute(string $code): ?TariffCodeDto
    {
        return $this->tariffCodeRepository->findByCode($code);
    }
}
