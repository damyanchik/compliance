<?php

declare(strict_types=1);

namespace App\Component\Tariff\Presentation\Http\ViewModel;

use Carbon\Carbon;
use App\Component\Tariff\Application\DTO\TariffCodeDto;
use Illuminate\Contracts\Support\Arrayable;

/** @implements Arrayable<string, mixed> */
readonly class TariffCodeViewModel implements Arrayable
{
    private function __construct(
        private int $id,
        private string $code,
        private string $description,
        private string $level,
        private Carbon $validFrom,
        private Carbon $validTo,
    )
    {}

    public static function fromTariffCodeDto(TariffCodeDto $dto): self
    {
        return new self(
            id: $dto->id,
            code: $dto->code,
            description: $dto->description,
            level: $dto->level->label(),
            validFrom: $dto->validFrom,
            validTo: $dto->validTo,
        );
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'code' => $this->code,
            'description' => $this->description,
            'level' => $this->level,
            'valid_from' => $this->validFrom?->toDateString(),
            'valid_to' => $this->validTo?->toDateString(),
        ];
    }
}
