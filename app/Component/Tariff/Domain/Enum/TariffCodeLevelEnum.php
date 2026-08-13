<?php

declare(strict_types=1);

namespace App\Component\Tariff\Domain\Enum;

enum TariffCodeLevelEnum: int
{
    case CHAPTER = 2;
    case HEADING = 4;
    case SUBHEADING = 6;
    case CN = 8;

    public function label(): string
    {
        return match ($this) {
            self::CHAPTER => 'chapter',
            self::HEADING => 'heading',
            self::SUBHEADING => 'subheading',
            self::CN => 'cn',
        };
    }
}
