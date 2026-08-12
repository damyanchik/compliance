<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('tariff_codes', function (Blueprint $table) {
            $table->id();

            $table->string('code', 8)->unique();
            $table->text('description');

            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('tariff_codes')
                ->nullOnDelete();

            $table->unsignedTinyInteger('level');

            $table->date('valid_from')->nullable();
            $table->date('valid_to')->nullable();

            $table->timestamps();

            $table->index('level');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tariff_codes');
    }
};
