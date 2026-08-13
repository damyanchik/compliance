<?php

declare(strict_types=1);

use App\Component\Tariff\Presentation\Http\Controller\ListTariffCodesController;
use App\Component\Tariff\Presentation\Http\Controller\ShowTariffCodeController;

Route::prefix('tariff-codes')->group(function (): void {
    Route::get('/', ListTariffCodesController::class)
        ->name('tariff-codes.index');

    Route::get('/{code}', ShowTariffCodeController::class)
        ->name('tariff-codes.show');
});
