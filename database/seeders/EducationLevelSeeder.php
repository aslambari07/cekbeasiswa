<?php

namespace Database\Seeders;

use App\Models\EducationLevel;
use Illuminate\Database\Seeder;

class EducationLevelSeeder extends Seeder
{
    public function run(): void
    {
        $levels = [
            ['name' => 'SMA / SMK', 'slug' => 'sma-smk', 'rank_order' => 1],
            ['name' => 'D3 / D4', 'slug' => 'd3-d4', 'rank_order' => 2],
            ['name' => 'S1 (Sarjana)', 'slug' => 's1', 'rank_order' => 3],
            ['name' => 'S2 (Magister)', 'slug' => 's2', 'rank_order' => 4],
            ['name' => 'S3 (Doktor)', 'slug' => 's3', 'rank_order' => 5],
        ];

        foreach ($levels as $level) {
            EducationLevel::updateOrCreate(
                ['slug' => $level['slug']],
                $level + ['is_active' => true]
            );
        }
    }
}
