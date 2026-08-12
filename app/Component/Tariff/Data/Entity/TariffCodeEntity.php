<?php

declare(strict_types=1);

namespace App\Component\Tariff\Data\Entity;

use App\Component\Tariff\Domain\Enum\TariffCodeLevelEnum;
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
