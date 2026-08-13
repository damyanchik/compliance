<?php

declare(strict_types=1);

namespace App\Component\Tariff\Presentation\Http\Controller;

use App\Component\Tariff\Application\DTO\TariffCodeDto;
use App\Component\Tariff\Application\Query\ListTariffCodes;
use App\Component\Tariff\Presentation\Http\Request\ListTariffCodesRequest;
use App\Component\Tariff\Presentation\Http\ViewModel\TariffCodeViewModel;
use Illuminate\Http\JsonResponse;

readonly class ListTariffCodesController
{
    public function __construct(private ListTariffCodes $query) {}

    public function __invoke(ListTariffCodesRequest $request): JsonResponse
    {
        $result = $this->query->execute(
            search: $request->search(),
            perPage: $request->perPage(),
            page: $request->page(),
        );

        $result = $result->map(
            fn (TariffCodeDto $dto): array => TariffCodeViewModel::fromTariffCodeDto($dto)->toArray(),
        );

        return response()->json([
            'data' => $result->items,
            'meta' => [
                'current_page' => $result->currentPage,
                'per_page' => $result->perPage,
                'total' => $result->total,
                'last_page' => $result->lastPage,
            ],
        ]);
    }
}
