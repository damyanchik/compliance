<?php

declare(strict_types=1);

namespace App\Component\Tariff\Infrastructure\Persistence\Eloquent\Entity;

use App\Component\Tariff\Domain\Enum\TariffCodeLevelEnum;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TariffCodeEntity extends Model
{
    protected $fillable = [
        'code',
        'description',
        'parent_id',
        'level',
        'valid_from',
        'valid_to',
    ];

    protected $casts = [
        'level' => TariffCodeLevelEnum::class,
        'valid_from' => CarbonImmutable::class,
        'valid_to' => CarbonImmutable::class,
        'created_at' => CarbonImmutable::class,
        'updated_at' => CarbonImmutable::class,
    ];

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
