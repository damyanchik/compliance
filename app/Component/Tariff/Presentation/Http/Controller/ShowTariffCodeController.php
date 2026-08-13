<?php

declare(strict_types=1);

namespace App\Component\Tariff\Presentation\Http\Controller;

use App\Component\Tariff\Application\DTO\TariffCodeDto;
use App\Component\Tariff\Application\Query\FindTariffCode;
use App\Component\Tariff\Presentation\Http\ViewModel\TariffCodeViewModel;
use Illuminate\Http\JsonResponse;

readonly class ShowTariffCodeController
{
    public function __construct(private FindTariffCode $query) {}

    public function __invoke(string $code): JsonResponse
    {
        $tariffCode = $this->query->execute($code);

        return $tariffCode instanceof TariffCodeDto
            ? response()->json([
                'data' => TariffCodeViewModel::fromTariffCodeDto($tariffCode)->toArray(),
            ])
            : response()->json(
                ['message' => 'Tariff code not found.'],
                404,
            );
    }
}
