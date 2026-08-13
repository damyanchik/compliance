<?php

declare(strict_types=1);

namespace App\Component\Tariff\Infrastructure\Persistence\Eloquent\Repository;

use App\Component\Common\Application\Pagination\PaginatedResult;
use App\Component\Tariff\Application\DTO\TariffCodeDto;
use App\Component\Tariff\Application\Port\TariffCodeRepository;
use App\Component\Tariff\Infrastructure\Persistence\Eloquent\Entity\TariffCodeEntity;
use App\Component\Tariff\Infrastructure\Persistence\Eloquent\Mapper\TariffCodeMapper;
use Illuminate\Database\Eloquent\Builder;

readonly class EloquentTariffCodeRepository implements TariffCodeRepository
{
    public function __construct(private TariffCodeMapper $mapper) {}

    public function list(
        ?string $search,
        ?int $perPage,
        ?int $page,
    ): PaginatedResult {
        $paginator = TariffCodeEntity::query()
            ->orderBy('code')
            ->when(
                value: $search,
                callback: fn (Builder $query) => $query->where(
                    fn (Builder $query) => $query
                        ->where('code', 'like', $search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%')
                ),
            )
            ->paginate(
                perPage: $perPage ?? 15,
                page: $page ?? 1,
            );

        return new PaginatedResult(
            items: $paginator->getCollection()
                ->map(
                    fn (TariffCodeEntity $entity): TariffCodeDto => $this->mapper->mapFromEntityToTariffCodeDto($entity),
                )
                ->all(),
            currentPage: $paginator->currentPage(),
            perPage: $paginator->perPage(),
            total: $paginator->total(),
            lastPage: $paginator->lastPage(),
        );
    }

    public function findByCode(string $code): ?TariffCodeDto
    {
        $entity = TariffCodeEntity::query()
            ->where('code', '=', $code)
            ->first();

        return $entity !== null
            ? $this->mapper->mapFromEntityToTariffCodeDto($entity)
            : null;
    }
}
