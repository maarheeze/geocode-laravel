<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Maarheeze\Geocode\Laravel\Model\GeocodeCacheEntry;

return new class extends Migration
{
    public function up(): void
    {
        $tableName = (new GeocodeCacheEntry())->getTable();

        Schema::create($tableName, static function (Blueprint $table): void {
            $table->id();

            $table->string('address')->unique();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);

            $table->timestamps();
        });
    }
};
