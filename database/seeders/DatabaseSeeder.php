<?php

namespace Database\Seeders;

use App\Models\ActivityLog;
use App\Models\Bookmark;
use App\Models\EducationLevel;
use App\Models\NotificationPreference;
use App\Models\Provider;
use App\Models\Scholarship;
use App\Models\ScholarshipCategory;
use App\Models\StudentAchievement;
use App\Models\StudentInterest;
use App\Models\StudentProfile;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            EducationLevelSeeder::class,
            ScholarshipCategorySeeder::class,
        ]);

        // System settings
        SystemSetting::setValue('platform_name', 'CEK BEASISWA', 'general', 'Nama platform');
        SystemSetting::setValue('match_weight_gpa', '30', 'matching', 'Bobot kriteria IPK (%)');
        SystemSetting::setValue('match_weight_level', '25', 'matching', 'Bobot kriteria Jenjang (%)');
        SystemSetting::setValue('match_weight_major', '20', 'matching', 'Bobot kriteria Jurusan (%)');
        SystemSetting::setValue('match_weight_province', '15', 'matching', 'Bobot kriteria Provinsi (%)');
        SystemSetting::setValue('match_weight_financial', '10', 'matching', 'Bobot kriteria Ekonomi/Prestasi (%)');

        $levels = EducationLevel::pluck('id', 'slug');
        $categories = ScholarshipCategory::pluck('id', 'slug');

        // 1. Admin User
        $admin = User::updateOrCreate(
            ['email' => 'admin@cekbeasiswa.id'],
            [
                'name' => 'Budi Santoso (Admin)',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        // 2. Demo Student User
        $student = User::updateOrCreate(
            ['email' => 'pelajar@cekbeasiswa.id'],
            [
                'name' => 'Ahmad Fauzi',
                'password' => Hash::make('password'),
                'role' => 'student',
                'status' => 'active',
                'email_verified_at' => now(),
            ]
        );

        $studentProfile = StudentProfile::updateOrCreate(
            ['user_id' => $student->id],
            [
                'full_name' => 'Ahmad Fauzi',
                'date_of_birth' => '2003-08-17',
                'education_level_id' => $levels['s1'],
                'institution_name' => 'Institut Teknologi Bandung',
                'major' => 'Teknik Informatika',
                'gpa' => 3.65,
                'gpa_scale' => 4.00,
                'graduation_year' => 2026,
                'province' => 'Jawa Barat',
                'city' => 'Bandung',
                'financial_status' => 'menengah',
                'is_underprivileged' => false,
                'is_remote_area' => false,
                'has_achievements' => true,
                'bio' => 'Mahasiswa S1 Teknik Informatika yang aktif dalam riset AI dan pengabdian masyarakat.',
            ]
        );
        $studentProfile->recalculateCompletion();

        StudentAchievement::firstOrCreate(
            ['student_profile_id' => $studentProfile->id, 'title' => 'Juara 1 Gemastik Divisi Data Mining'],
            ['level' => 'nasional', 'year' => 2025, 'organizer' => 'Puspresnas Kemendikbudristek']
        );
        StudentInterest::firstOrCreate(['student_profile_id' => $studentProfile->id, 'interest' => 'Kecerdasan Buatan']);
        StudentInterest::firstOrCreate(['student_profile_id' => $studentProfile->id, 'interest' => 'Teknologi Pendidikan']);

        NotificationPreference::updateOrCreate(
            ['user_id' => $student->id],
            ['email_new_match' => true, 'email_deadline_reminder' => true, 'email_status_update' => true, 'reminder_days_before' => 7]
        );

        // Additional sample students
        $extraStudents = [
            ['name' => 'Dewi Sartika', 'email' => 'dewi.s@student.ui.ac.id', 'level' => 's1', 'major' => 'Ilmu Ekonomi', 'gpa' => 3.72, 'province' => 'DKI Jakarta', 'status' => 'active'],
            ['name' => 'Hendra Kurniawan', 'email' => 'hendra.k@ugm.ac.id', 'level' => 's2', 'major' => 'Teknik Sipil', 'gpa' => 3.55, 'province' => 'DI Yogyakarta', 'status' => 'active'],
            ['name' => 'Kartika Sari', 'email' => 'kartika.s@unair.ac.id', 'level' => 's1', 'major' => 'Kedokteran', 'gpa' => 3.80, 'province' => 'Jawa Timur', 'status' => 'active'],
        ];

        foreach ($extraStudents as $es) {
            $u = User::updateOrCreate(
                ['email' => $es['email']],
                [
                    'name' => $es['name'],
                    'password' => Hash::make('password'),
                    'role' => 'student',
                    'status' => $es['status'],
                    'email_verified_at' => now(),
                ]
            );
            $sp = StudentProfile::updateOrCreate(
                ['user_id' => $u->id],
                [
                    'full_name' => $es['name'],
                    'education_level_id' => $levels[$es['level']],
                    'major' => $es['major'],
                    'gpa' => $es['gpa'],
                    'province' => $es['province'],
                    'financial_status' => 'menengah',
                ]
            );
            $sp->recalculateCompletion();
        }

        // 3. Providers
        $providerSpecs = [
            [
                'email' => 'mitra@cekbeasiswa.id',
                'user_name' => 'Siti Maesaroh (Djarum Foundation)',
                'institution_name' => 'Djarum Foundation',
                'institution_type' => 'yayasan',
                'province' => 'DKI Jakarta',
                'website' => 'https://djarumbeasiswaplus.org',
                'description' => 'Program pengembangan soft skills dan beasiswa prestasi untuk mahasiswa S1/D4 berprestasi di Indonesia.',
                'status' => 'verified',
            ],
            [
                'email' => 'lpdp@kemenkeu.go.id',
                'user_name' => 'LPDP Kemenkeu RI',
                'institution_name' => 'Kemenkeu RI (LPDP)',
                'institution_type' => 'pemerintah',
                'province' => 'DKI Jakarta',
                'website' => 'https://lpdp.kemenkeu.go.id',
                'description' => 'Lembaga Pengelola Dana Pendidikan Kementerian Keuangan Republik Indonesia.',
                'status' => 'verified',
            ],
            [
                'email' => 'beasiswa@kemdikbud.go.id',
                'user_name' => 'Puslapdik Kemendikbudristek',
                'institution_name' => 'Kemendikbudristek',
                'institution_type' => 'pemerintah',
                'province' => 'DKI Jakarta',
                'website' => 'https://beasiswaunggulan.kemdikbud.go.id',
                'description' => 'Direktorat Jenderal Pendidikan Tinggi dan Pusat Layanan Pembiayaan Pendidikan.',
                'status' => 'verified',
            ],
            [
                'email' => 'csr@bi.go.id',
                'user_name' => 'Program Sosial Bank Indonesia',
                'institution_name' => 'Bank Indonesia',
                'institution_type' => 'pemerintah',
                'province' => 'DKI Jakarta',
                'website' => 'https://www.bi.go.id',
                'description' => 'Beasiswa Bank Indonesia dan komunitas Generasi Baru Indonesia (GenBI).',
                'status' => 'verified',
            ],
            [
                'email' => 'brilian@bri.co.id',
                'user_name' => 'Bank BRI Human Capital',
                'institution_name' => 'Bank BRI',
                'institution_type' => 'bumn',
                'province' => 'DKI Jakarta',
                'website' => 'https://e-recruitment.bri.co.id/brilianscholarship',
                'description' => 'BRILiaN Scholarship Program untuk mahasiswa S1 berprestasi dengan ikatan dinas.',
                'status' => 'verified',
            ],
            [
                'email' => 'bpsdm@acehprov.go.id',
                'user_name' => 'BPSDM Pemerintah Aceh',
                'institution_name' => 'BPSDM Aceh',
                'institution_type' => 'pemerintah',
                'province' => 'Aceh',
                'website' => 'https://bpsdm.acehprov.go.id',
                'description' => 'Badan Pengembangan Sumber Daya Manusia Pemerintah Aceh.',
                'status' => 'verified',
            ],
            [
                'email' => 'tanoto@tanotofoundation.org',
                'user_name' => 'Tanoto Foundation',
                'institution_name' => 'Tanoto Foundation',
                'institution_type' => 'yayasan',
                'province' => 'DKI Jakarta',
                'website' => 'https://www.tanotofoundation.org',
                'description' => 'Program kepemimpinan TELADAN untuk mahasiswa S1 di perguruan tinggi mitra.',
                'status' => 'pending',
            ],
        ];

        $providers = [];
        foreach ($providerSpecs as $ps) {
            $u = User::updateOrCreate(
                ['email' => $ps['email']],
                [
                    'name' => $ps['user_name'],
                    'password' => Hash::make('password'),
                    'role' => 'provider',
                    'status' => 'active',
                    'email_verified_at' => now(),
                ]
            );

            $providers[$ps['institution_name']] = Provider::updateOrCreate(
                ['user_id' => $u->id],
                [
                    'institution_name' => $ps['institution_name'],
                    'institution_type' => $ps['institution_type'],
                    'description' => $ps['description'],
                    'website' => $ps['website'],
                    'contact_email' => $ps['email'],
                    'province' => $ps['province'],
                    'verification_status' => $ps['status'],
                    'verified_by' => $ps['status'] === 'verified' ? $admin->id : null,
                    'verified_at' => $ps['status'] === 'verified' ? now()->subDays(15) : null,
                ]
            );
        }

        // 4. Scholarships
        $scholarshipsData = [
            [
                'title' => 'Beasiswa LPDP Reguler',
                'provider' => 'Kemenkeu RI (LPDP)',
                'category' => 'pemerintah',
                'funding_type' => 'full_funded',
                'icon' => 'lucide:landmark',
                'levels' => ['s2', 's3'],
                'min_gpa' => 3.00,
                'majors' => null,
                'provinces' => null,
                'financial_requirement' => 'any',
                'days_offset' => 45,
                'status' => 'published',
                'is_featured' => true,
                'url' => 'https://beasiswalpdp.kemenkeu.go.id',
                'description' => 'Beasiswa penuh jenjang Magister (S2) dan Doktor (S3) di perguruan tinggi terbaik dalam dan luar negeri bagi Warga Negara Indonesia.',
                'benefits' => ['Biaya Pendaftaran & SPP Penuh (Tuition Fee)', 'Tunjangan Hidup Bulanan', 'Biaya Transportasi & Visa', 'Asuransi Kesehatan & Tunjangan Buku'],
                'documents' => ['KTP & Kartu Keluarga', 'Ijazah & Transkrip Nilai Terakhir', 'Sertifikat TOEFL/IELTS Resmi', 'Esai Kontribusi untuk Indonesia', 'Surat Rekomendasi Akademik/Tokoh'],
            ],
            [
                'title' => 'Beasiswa Unggulan Kemendikbudristek',
                'provider' => 'Kemendikbudristek',
                'category' => 'pemerintah',
                'funding_type' => 'full_funded',
                'icon' => 'lucide:book-open',
                'levels' => ['s1', 's2', 's3'],
                'min_gpa' => 3.25,
                'majors' => null,
                'provinces' => null,
                'financial_requirement' => 'berprestasi',
                'days_offset' => 30,
                'status' => 'published',
                'is_featured' => true,
                'url' => 'https://beasiswaunggulan.kemdikbud.go.id',
                'description' => 'Beasiswa bagi masyarakat berprestasi tingkat nasional/internasional yang sedang menempuh pendidikan S1, S2, maupun S3 di PTN/PTS terakreditasi.',
                'benefits' => ['Biaya Pendidikan Penuh (UKT/SPP)', 'Biaya Hidup Bulanan', 'Tunjangan Buku Tahunan'],
                'documents' => ['KTP & KTM / LoA Unconditional', 'Transkrip Nilai / KHS Terakhir', 'Sertifikat Prestasi Nasional/Internasional', 'Esai Bahasa Indonesia (1000-1500 kata)', 'Surat Rekomendasi Dosen'],
            ],
            [
                'title' => 'Djarum Beasiswa Plus',
                'provider' => 'Djarum Foundation',
                'category' => 'swasta',
                'funding_type' => 'partial',
                'icon' => 'lucide:award',
                'levels' => ['s1', 'd3-d4'],
                'min_gpa' => 3.00,
                'majors' => null,
                'provinces' => null,
                'financial_requirement' => 'berprestasi',
                'days_offset' => 14,
                'status' => 'published',
                'is_featured' => true,
                'url' => 'https://register.djarumbeasiswaplus.org',
                'description' => 'Selain dana bantuan pendidikan Rp1.000.000/bulan selama 1 tahun, Beswan Djarum mendapatkan pelatihan soft skills kepemimpinan dan karakter.',
                'benefits' => ['Dana Beasiswa Rp1.000.000 / bulan selama 1 tahun', 'Nation Building & Character Building', 'Leadership Development & Community Empowerment'],
                'documents' => ['KTP & KTM Aktif Semester IV', 'Transkrip Nilai sampai Semester III (Min. IPK 3.00)', 'Surat Keterangan Aktif Organisasi', 'Pas Foto 4x6 Berwarna'],
            ],
            [
                'title' => 'Beasiswa Bank Indonesia (GenBI)',
                'provider' => 'Bank Indonesia',
                'category' => 'pemerintah',
                'funding_type' => 'partial',
                'icon' => 'lucide:building-2',
                'levels' => ['s1', 'd3-d4'],
                'min_gpa' => 3.00,
                'majors' => 'Teknik Informatika, Ilmu Ekonomi, Manajemen, Akuntansi, Statistika, Hukum',
                'provinces' => null,
                'financial_requirement' => 'any',
                'days_offset' => 21,
                'status' => 'published',
                'is_featured' => true,
                'url' => 'https://www.bi.go.id',
                'description' => 'Program beasiswa Bank Indonesia bagi mahasiswa S1/D4 perguruan tinggi negeri mitra dengan pembinaan komunitas Generasi Baru Indonesia.',
                'benefits' => ['Bantuan Biaya Pendidikan per Semester', 'Keanggotaan Komunitas GenBI Nasional', 'Pelatihan Kepemimpinan & Literasi Keuangan'],
                'documents' => ['KTP & KTM', 'Transkrip Nilai (Min. 40 SKS)', 'Motivation Letter & Resume', 'Surat Rekomendasi Fakultas'],
            ],
            [
                'title' => 'Indonesian International Student Mobility Awards (IISMA)',
                'provider' => 'Kemendikbudristek',
                'category' => 'internasional',
                'funding_type' => 'full_funded',
                'icon' => 'lucide:globe',
                'levels' => ['s1', 'd3-d4'],
                'min_gpa' => 3.00,
                'majors' => null,
                'provinces' => null,
                'financial_requirement' => 'any',
                'days_offset' => 10,
                'status' => 'published',
                'is_featured' => true,
                'url' => 'https://iisma.kemdikbud.go.id',
                'description' => 'Program pertukaran mahasiswa sarjana dan vokasi Indonesia untuk belajar selama 1 semester di universitas top dunia.',
                'benefits' => ['Tuition Fee Universitas Luar Negeri', 'Tiket Pesawat PP & Visa', 'Living Allowance & Asuransi Kesehatan'],
                'documents' => ['Transkrip Akademik Resmi (IPK >= 3.00)', 'Sertifikat IELTS / TOEFL iBT / Duolingo', 'Esai Jawaban Aplikasi IISMA', 'Surat Rekomendasi Kepala Prodi'],
            ],
            [
                'title' => 'BRILiaN Scholarship Program',
                'provider' => 'Bank BRI',
                'category' => 'swasta',
                'funding_type' => 'full_funded',
                'icon' => 'lucide:briefcase',
                'levels' => ['s1'],
                'min_gpa' => 3.25,
                'majors' => 'Teknik Informatika, Sistem Informasi, Matematika, Statistika, Ekonomi, Manajemen',
                'provinces' => null,
                'financial_requirement' => 'berprestasi',
                'days_offset' => 18,
                'status' => 'published',
                'is_featured' => true,
                'url' => 'https://e-recruitment.bri.co.id',
                'description' => 'Beasiswa penuh bagi mahasiswa semester 5-7 bidang STEM dan Ekonomi dengan peluang berkarier di BRI melalui BRILiaN Future Leader Program.',
                'benefits' => ['Bantuan UKT Penuh', 'Uang Saku Bulanan & Tunjangan Skripsi', 'Laptop/Fasilitas Penunjang & Kesempatan Karier'],
                'documents' => ['KTP & KTM', 'Transkrip Nilai Terakhir', 'CV & Portofolio Organisasi', 'Surat Pernyataan Bersedia Mengikuti Seleksi'],
            ],
            [
                'title' => 'Beasiswa Pemerintah Aceh (BPSDM)',
                'provider' => 'BPSDM Aceh',
                'category' => 'daerah-afirmasi',
                'funding_type' => 'full_funded',
                'icon' => 'lucide:map-pin',
                'levels' => ['s1', 's2', 's3'],
                'min_gpa' => 3.00,
                'majors' => null,
                'provinces' => 'Aceh',
                'financial_requirement' => 'any',
                'days_offset' => 60,
                'status' => 'published',
                'is_featured' => false,
                'url' => 'https://bpsdm.acehprov.go.id',
                'description' => 'Beasiswa penuh Pemerintah Aceh untuk putra-putri Aceh yang menempuh pendidikan tinggi di dalam maupun luar negeri.',
                'benefits' => ['Biaya Pendidikan Penuh', 'Biaya Hidup & Pemondokan', 'Bantuan Penelitian Tugas Akhir'],
                'documents' => ['KTP & Kartu Keluarga Provinsi Aceh', 'Surat Keterangan Aktif Kuliah / LoA', 'Transkrip Nilai Terakhir', 'Surat Pernyataan Tidak Menerima Beasiswa Lain'],
            ],
            [
                'title' => 'Beasiswa Karya Nusantara SMA/SMK',
                'provider' => 'Djarum Foundation',
                'category' => 'prestasi',
                'funding_type' => 'full_funded',
                'icon' => 'lucide:pencil',
                'levels' => ['sma-smk'],
                'min_gpa' => 80.00,
                'majors' => null,
                'provinces' => null,
                'financial_requirement' => 'kurang_mampu',
                'days_offset' => 5,
                'status' => 'published',
                'is_featured' => false,
                'url' => 'https://cekbeasiswa.id',
                'description' => 'Program bantuan biaya sekolah penuh bagi siswa SMA/SMK berprestasi dari keluarga prasejahtera.',
                'benefits' => ['Pembebasan SPP Sekolah', 'Bantuan Seragam & Buku Pelajaran', 'Mentoring Persiapan UTBK/SNBT'],
                'documents' => ['Kartu Pelajar & KK', 'Rapor 2 Semester Terakhir', 'Surat Keterangan Tidak Mampu (SKTM)'],
            ],
            [
                'title' => 'Beasiswa Prestasi Bakti Nusantara',
                'provider' => 'Djarum Foundation',
                'category' => 'swasta',
                'funding_type' => 'full_funded',
                'icon' => 'lucide:sparkles',
                'levels' => ['s1'],
                'min_gpa' => 3.30,
                'majors' => 'Teknik Informatika, Teknik Elektro, Pendidikan',
                'provinces' => 'Jawa Barat, Jawa Tengah, Jawa Timur',
                'financial_requirement' => 'berprestasi',
                'days_offset' => 35,
                'status' => 'submitted',
                'is_featured' => false,
                'url' => 'https://djarumbeasiswaplus.org',
                'description' => 'Program baru untuk mendukung inovasi teknologi pendidikan di pulau Jawa.',
                'benefits' => ['Biaya Kuliah Penuh', 'Dana Riset Inovasi'],
                'documents' => ['KTM', 'Transkrip Nilai', 'Proposal Inovasi'],
            ],
            [
                'title' => 'TELADAN Leadership Program',
                'provider' => 'Tanoto Foundation',
                'category' => 'prestasi',
                'funding_type' => 'full_funded',
                'icon' => 'lucide:users',
                'levels' => ['s1'],
                'min_gpa' => 3.25,
                'majors' => null,
                'provinces' => null,
                'financial_requirement' => 'berprestasi',
                'days_offset' => 40,
                'status' => 'submitted',
                'is_featured' => false,
                'url' => 'https://www.tanotofoundation.org',
                'description' => 'Pengembangan kepemimpinan terstruktur dan tunjangan kuliah penuh bagi mahasiswa semester 1 perguruan tinggi mitra.',
                'benefits' => ['Biaya Kuliah Penuh', 'Tunjangan Hidup Bulanan', 'Program Pelatihan Kepemimpinan 3.5 Tahun'],
                'documents' => ['Kartu Tanda Mahasiswa', 'Rapor SMA / Nilai UTBK', 'Esai Kepemimpinan'],
            ],
            [
                'title' => 'Djarum Ristek Fellowship (Draft/Ditolak Demo)',
                'provider' => 'Djarum Foundation',
                'category' => 'swasta',
                'funding_type' => 'partial',
                'icon' => 'lucide:flask-conical',
                'levels' => ['s2'],
                'min_gpa' => 3.50,
                'majors' => null,
                'provinces' => null,
                'financial_requirement' => 'any',
                'days_offset' => 25,
                'status' => 'rejected',
                'is_featured' => false,
                'url' => null,
                'description' => 'Contoh program yang ditolak admin karena dokumen panduan dan tautan pendaftaran belum lengkap.',
                'benefits' => ['Dana Riset'],
                'documents' => ['Proposal Riset'],
            ],
        ];

        $createdScholarships = [];
        foreach ($scholarshipsData as $sd) {
            $slug = Str::slug($sd['title']);
            $provider = $providers[$sd['provider']];

            $scholarship = Scholarship::updateOrCreate(
                ['slug' => $slug],
                [
                    'provider_id' => $provider->id,
                    'category_id' => $categories[$sd['category']],
                    'title' => $sd['title'],
                    'description' => $sd['description'],
                    'funding_type' => $sd['funding_type'],
                    'icon' => $sd['icon'],
                    'opening_date' => now()->subDays(15)->toDateString(),
                    'deadline' => now()->addDays($sd['days_offset'])->toDateString(),
                    'registration_url' => $sd['url'],
                    'status' => $sd['status'],
                    'rejection_reason' => $sd['status'] === 'rejected' ? 'Tautan pendaftaran resmi dan detail syarat berkas belum lengkap.' : null,
                    'approved_by' => $sd['status'] === 'published' ? $admin->id : null,
                    'approved_at' => $sd['status'] === 'published' ? now()->subDays(10) : null,
                    'published_at' => $sd['status'] === 'published' ? now()->subDays(10) : null,
                    'is_featured' => $sd['is_featured'],
                    'views_count' => rand(120, 1850),
                ]
            );

            $scholarship->requirement()->updateOrCreate(
                ['scholarship_id' => $scholarship->id],
                [
                    'min_gpa' => $sd['min_gpa'],
                    'eligible_majors' => $sd['majors'],
                    'eligible_provinces' => $sd['provinces'],
                    'financial_requirement' => $sd['financial_requirement'],
                ]
            );

            $levelIds = collect($sd['levels'])->map(fn ($slugKey) => $levels[$slugKey])->all();
            $scholarship->educationLevels()->sync($levelIds);

            if ($scholarship->benefits()->count() === 0) {
                foreach ($sd['benefits'] as $idx => $benefitTitle) {
                    $scholarship->benefits()->create(['title' => $benefitTitle, 'sort_order' => $idx + 1]);
                }
            }

            if ($scholarship->documents()->count() === 0) {
                foreach ($sd['documents'] as $idx => $docName) {
                    $scholarship->documents()->create(['document_name' => $docName, 'is_required' => true, 'sort_order' => $idx + 1]);
                }
            }

            if ($scholarship->timelines()->count() === 0) {
                $scholarship->timelines()->createMany([
                    ['phase_name' => 'Pendaftaran Dibuka', 'phase_date' => now()->subDays(15)->toDateString(), 'sort_order' => 1],
                    ['phase_name' => 'Batas Akhir (Deadline)', 'phase_date' => now()->addDays($sd['days_offset'])->toDateString(), 'sort_order' => 2],
                    ['phase_name' => 'Pengumuman Seleksi', 'phase_date' => now()->addDays($sd['days_offset'] + 30)->toDateString(), 'sort_order' => 3],
                ]);
            }

            $createdScholarships[$slug] = $scholarship;
        }

        // 5. Initial bookmarks for demo student
        $djarum = $createdScholarships['djarum-beasiswa-plus'] ?? null;
        $unggulan = $createdScholarships['beasiswa-unggulan-kemendikbudristek'] ?? null;
        $bi = $createdScholarships['beasiswa-bank-indonesia-genbi'] ?? null;

        if ($djarum) {
            Bookmark::updateOrCreate(
                ['user_id' => $student->id, 'scholarship_id' => $djarum->id],
                ['status' => 'preparing_documents', 'notes' => 'Sedang melengkapi surat aktif organisasi kampus.', 'reminder_email' => true]
            );
        }
        if ($unggulan) {
            Bookmark::updateOrCreate(
                ['user_id' => $student->id, 'scholarship_id' => $unggulan->id],
                ['status' => 'applied', 'notes' => 'Sudah unggah esai dan sertifikat Gemastik.', 'submitted_at' => now()->subDays(3), 'reminder_email' => true]
            );
        }
        if ($bi) {
            Bookmark::updateOrCreate(
                ['user_id' => $student->id, 'scholarship_id' => $bi->id],
                ['status' => 'saved', 'reminder_email' => true]
            );
        }

        ActivityLog::firstOrCreate(
            ['action' => 'system.seeded', 'description' => 'Inisialisasi data awal platform CEK BEASISWA'],
            ['user_id' => $admin->id, 'created_at' => now()]
        );
    }
}
