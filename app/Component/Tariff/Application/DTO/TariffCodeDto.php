<?php

declare(strict_types=1);

namespace App\Component\Tariff\Application\DTO;

use App\Component\Tariff\Domain\Enum\TariffCodeLevelEnum;
use Carbon\Carbon;

readonly class TariffCodeDto
{
    public function __construct(
        public int $id,
        public string $code,
        public string $description,
        public ?string $parentId,
        public TariffCodeLevelEnum $level,
        public ?Carbon $validFrom,
        public ?Carbon $validTo,
        public Carbon $createdAt,
        public Carbon $updatedAt,
    ) {}
}
