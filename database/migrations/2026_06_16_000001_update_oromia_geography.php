<?php

use App\Support\GeographyData;
use Database\Seeders\GeographySeeder;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        (new GeographySeeder)->seedRegion('Oromia', GeographyData::regions()['Oromia'], replaceExisting: true);
    }

    public function down(): void
    {
        (new GeographySeeder)->seedRegion('Oromia', [
            'East Shewa' => ['Adama', 'Bishoftu'],
            'West Shewa' => ['Ambo', 'Weliso'],
        ], replaceExisting: true);
    }
};
