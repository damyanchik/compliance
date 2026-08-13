<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Component\Tariff\Domain\Enum\TariffCodeLevelEnum;
use App\Component\Tariff\Infrastructure\Persistence\Eloquent\Entity\TariffCodeEntity;
use Illuminate\Database\Seeder;

final class TariffCodeSeeder extends Seeder
{
    public function run(): void
    {
        $chapter01 = TariffCodeEntity::query()->create([
            'code' => '01',
            'description' => 'Live animals',
            'parent_id' => null,
            'level' => TariffCodeLevelEnum::CHAPTER->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        $heading0101 = TariffCodeEntity::query()->create([
            'code' => '0101',
            'description' => 'Live horses, asses, mules and hinnies',
            'parent_id' => $chapter01->id,
            'level' => TariffCodeLevelEnum::HEADING->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        $subheading010121 = TariffCodeEntity::query()->create([
            'code' => '010121',
            'description' => 'Pure-bred breeding horses',
            'parent_id' => $heading0101->id,
            'level' => TariffCodeLevelEnum::SUBHEADING->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        TariffCodeEntity::query()->create([
            'code' => '01012100',
            'description' => 'Pure-bred breeding horses',
            'parent_id' => $subheading010121->id,
            'level' => TariffCodeLevelEnum::CN->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        $subheading010129 = TariffCodeEntity::query()->create([
            'code' => '010129',
            'description' => 'Other horses',
            'parent_id' => $heading0101->id,
            'level' => TariffCodeLevelEnum::SUBHEADING->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        TariffCodeEntity::query()->create([
            'code' => '01012910',
            'description' => 'Horses for slaughter',
            'parent_id' => $subheading010129->id,
            'level' => TariffCodeLevelEnum::CN->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        TariffCodeEntity::query()->create([
            'code' => '01012990',
            'description' => 'Other horses',
            'parent_id' => $subheading010129->id,
            'level' => TariffCodeLevelEnum::CN->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        $heading0102 = TariffCodeEntity::query()->create([
            'code' => '0102',
            'description' => 'Live bovine animals',
            'parent_id' => $chapter01->id,
            'level' => TariffCodeLevelEnum::HEADING->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        $subheading010221 = TariffCodeEntity::query()->create([
            'code' => '010221',
            'description' => 'Pure-bred breeding cattle',
            'parent_id' => $heading0102->id,
            'level' => TariffCodeLevelEnum::SUBHEADING->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        TariffCodeEntity::query()->create([
            'code' => '01022110',
            'description' => 'Pure-bred breeding heifers',
            'parent_id' => $subheading010221->id,
            'level' => TariffCodeLevelEnum::CN->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        TariffCodeEntity::query()->create([
            'code' => '01022130',
            'description' => 'Pure-bred breeding cows',
            'parent_id' => $subheading010221->id,
            'level' => TariffCodeLevelEnum::CN->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        $chapter02 = TariffCodeEntity::query()->create([
            'code' => '02',
            'description' => 'Meat and edible meat offal',
            'parent_id' => null,
            'level' => TariffCodeLevelEnum::CHAPTER->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        $heading0201 = TariffCodeEntity::query()->create([
            'code' => '0201',
            'description' => 'Meat of bovine animals, fresh or chilled',
            'parent_id' => $chapter02->id,
            'level' => TariffCodeLevelEnum::HEADING->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        $subheading020110 = TariffCodeEntity::query()->create([
            'code' => '020110',
            'description' => 'Carcasses and half-carcasses',
            'parent_id' => $heading0201->id,
            'level' => TariffCodeLevelEnum::SUBHEADING->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);

        TariffCodeEntity::query()->create([
            'code' => '02011000',
            'description' => 'Carcasses and half-carcasses of bovine animals',
            'parent_id' => $subheading020110->id,
            'level' => TariffCodeLevelEnum::CN->value,
            'valid_from' => '2026-01-01',
            'valid_to' => null,
        ]);
    }
}
