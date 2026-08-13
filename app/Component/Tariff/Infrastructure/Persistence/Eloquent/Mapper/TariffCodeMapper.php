<?php

declare(strict_types=1);

namespace App\Component\Tariff\Infrastructure\Persistence\Eloquent\Mapper;

use App\Component\Tariff\Application\DTO\TariffCodeDto;
use App\Component\Tariff\Infrastructure\Persistence\Eloquent\Entity\TariffCodeEntity;

class TariffCodeMapper
{
    public function mapFromEntityToTariffCodeDto(TariffCodeEntity $entity): TariffCodeDto
    {
        return new TariffCodeDto(
            id: $entity->id,
            code: $entity->code,
            description: $entity->description,
            parentId: $entity->parent_id,
            level: $entity->level,
            validFrom: $entity->valid_from,
            validTo: $entity->valid_to,
            createdAt: $entity->created_at,
            updatedAt: $entity->updated_at,
        );
    }
}
