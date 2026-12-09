<?php

namespace Database\Seeders;

use App\Models\ScholarshipCategory;
use Illuminate\Database\Seeder;

class ScholarshipCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Pemerintah',
                'slug' => 'pemerintah',
                'description' => 'Program beasiswa resmi dari kementerian, lembaga negara, dan instansi pemerintah.',
                'icon' => 'lucide:landmark',
            ],
            [
                'name' => 'Swasta & Yayasan',
                'slug' => 'swasta',
                'description' => 'Beasiswa dari perusahaan swasta, BUMN, dan yayasan filantropi pendidikan.',
                'icon' => 'lucide:building-2',
            ],
            [
                'name' => 'Prestasi & Kepemimpinan',
                'slug' => 'prestasi',
                'description' => 'Program khusus mahasiswa dan pelajar berprestasi akademik maupun non-akademik.',
                'icon' => 'lucide:award',
            ],
            [
                'name' => 'Daerah & Afirmasi',
                'slug' => 'daerah-afirmasi',
                'description' => 'Beasiswa pemerintah daerah dan jalur afirmasi wilayah 3T.',
                'icon' => 'lucide:map-pin',
            ],
            [
                'name' => 'Pertukaran & Internasional',
                'slug' => 'internasional',
                'description' => 'Program mobilitas internasional, pertukaran pelajar, dan studi luar negeri.',
                'icon' => 'lucide:globe',
            ],
        ];

        foreach ($categories as $category) {
            ScholarshipCategory::updateOrCreate(
                ['slug' => $category['slug']],
                $category + ['is_active' => true]
            );
        }
    }
}
