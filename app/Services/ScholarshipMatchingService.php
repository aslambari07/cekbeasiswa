<?php

namespace App\Services;

use App\Models\EligibilityCheck;
use App\Models\Scholarship;
use App\Models\StudentProfile;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\Support\Collection;

class ScholarshipMatchingService
{
    public function getWeights(): array
    {
        return [
            'gpa' => (int) SystemSetting::getValue('match_weight_gpa', 30),
            'level' => (int) SystemSetting::getValue('match_weight_level', 25),
            'major' => (int) SystemSetting::getValue('match_weight_major', 20),
            'province' => (int) SystemSetting::getValue('match_weight_province', 15),
            'financial' => (int) SystemSetting::getValue('match_weight_financial', 10),
        ];
    }

    /**
     * Evaluate and persist matching results for all active published scholarships.
     *
     * @return Collection<int, EligibilityCheck>
     */
    public function evaluateAllForStudent(User $user): Collection
    {
        $profile = $user->studentProfile()->with(['educationLevel', 'achievements', 'interests'])->first();

        $scholarships = Scholarship::active()
            ->with(['requirement', 'educationLevels', 'provider', 'category'])
            ->orderBy('deadline')
            ->get();

        $results = collect();

        foreach ($scholarships as $scholarship) {
            $results->push($this->evaluateScholarship($user, $scholarship, $profile));
        }

        return $results->sortByDesc(fn (EligibilityCheck $check) => [
            $check->is_eligible ? 1 : 0,
            $check->match_percentage,
        ])->values();
    }

    public function evaluateScholarship(User $user, Scholarship $scholarship, ?StudentProfile $profile = null): EligibilityCheck
    {
        $profile ??= $user->studentProfile()->with(['educationLevel', 'achievements'])->first();
        $requirement = $scholarship->requirement;
        $weights = $this->getWeights();
        $totalWeight = max(1, array_sum($weights));

        $passed = [];
        $failed = [];
        $missing = [];
        $suggestions = [];
        $earnedScore = 0.0;
        $mandatoryFailed = false;

        if (!$profile) {
            return EligibilityCheck::updateOrCreate(
                ['user_id' => $user->id, 'scholarship_id' => $scholarship->id],
                [
                    'match_percentage' => 0,
                    'is_eligible' => false,
                    'criteria_passed' => [],
                    'criteria_failed' => ['Profil akademik belum dibuat.'],
                    'missing_info' => ['Jenjang pendidikan', 'IPK / Nilai rata-rata', 'Jurusan', 'Provinsi domisili'],
                    'improvement_suggestions' => ['Lengkapi profil akademik Anda terlebih dahulu untuk mendapatkan hasil pencocokan yang akurat.'],
                    'checked_at' => now(),
                ]
            );
        }

        // 1. Education Level (Mandatory if scholarship specifies levels)
        $targetLevels = $scholarship->educationLevels;
        if ($targetLevels->isNotEmpty()) {
            if (!$profile->education_level_id) {
                $missing[] = 'Jenjang pendidikan belum diisi.';
                $suggestions[] = 'Pilih jenjang pendidikan Anda di halaman Profil Akademik.';
                $mandatoryFailed = true;
            } elseif ($targetLevels->contains('id', $profile->education_level_id)) {
                $passed[] = 'Jenjang pendidikan sesuai (' . ($profile->educationLevel->name ?? '-') . ')';
                $earnedScore += $weights['level'];
            } else {
                $allowedNames = $targetLevels->pluck('name')->implode(', ');
                $failed[] = "Jenjang pendidikan tidak sesuai (dibutuhkan: {$allowedNames})";
                $mandatoryFailed = true;
            }
        } else {
            $passed[] = 'Terbuka untuk semua jenjang pendidikan';
            $earnedScore += $weights['level'];
        }

        // 2. GPA / Academic Score (Mandatory if scholarship specifies min_gpa)
        $minGpa = $requirement?->min_gpa !== null ? (float) $requirement->min_gpa : null;
        if ($minGpa !== null && $minGpa > 0) {
            if ($profile->gpa === null) {
                $missing[] = 'IPK / Nilai rata-rata belum diisi.';
                $suggestions[] = "Masukkan nilai IPK / rapor Anda (minimal {$minGpa} untuk beasiswa ini).";
                $mandatoryFailed = true;
            } else {
                $studentGpa = (float) $profile->gpa;
                // Handle scale mismatch gracefully (e.g. student 0-4 vs scholarship 0-100 or vice versa)
                $comparableGpa = $studentGpa;
                if ($minGpa > 4.0 && $studentGpa <= 4.0) {
                    $comparableGpa = $studentGpa * 25;
                } elseif ($minGpa <= 4.0 && $studentGpa > 4.0) {
                    $comparableGpa = $studentGpa / 25;
                }

                if ($comparableGpa >= $minGpa) {
                    $passed[] = "IPK memenuhi syarat (Anda: {$studentGpa}, Min: {$minGpa})";
                    $earnedScore += $weights['gpa'];
                } else {
                    $failed[] = "IPK belum memenuhi syarat minimal ({$studentGpa} < {$minGpa})";
                    $suggestions[] = "Tingkatkan IPK/nilai rata-rata Anda minimal mencapai {$minGpa}.";
                    $mandatoryFailed = true;
                }
            }
        } else {
            $passed[] = 'Tidak ada batas minimal IPK';
            $earnedScore += $weights['gpa'];
        }

        // 3. Eligible Majors (Mandatory if specified)
        $allowedMajors = $requirement ? $requirement->majorsArray() : [];
        if (!empty($allowedMajors)) {
            if (empty($profile->major)) {
                $missing[] = 'Jurusan / Program Studi belum diisi.';
                $suggestions[] = 'Isi jurusan atau program studi Anda di Profil Akademik.';
                $mandatoryFailed = true;
            } else {
                $studentMajor = mb_strtolower(trim($profile->major));
                $matchedMajor = collect($allowedMajors)->contains(function ($m) use ($studentMajor) {
                    $mLower = mb_strtolower($m);
                    return str_contains($studentMajor, $mLower) || str_contains($mLower, $studentMajor);
                });

                if ($matchedMajor) {
                    $passed[] = "Jurusan sesuai ({$profile->major})";
                    $earnedScore += $weights['major'];
                } else {
                    $failed[] = 'Jurusan tidak termasuk dalam daftar yang diprioritaskan (' . implode(', ', array_slice($allowedMajors, 0, 4)) . ')';
                    $mandatoryFailed = true;
                }
            }
        } else {
            $passed[] = 'Terbuka untuk semua jurusan';
            $earnedScore += $weights['major'];
        }

        // 4. Eligible Provinces (Mandatory if specified)
        $allowedProvinces = $requirement ? $requirement->provincesArray() : [];
        if (!empty($allowedProvinces)) {
            if (empty($profile->province)) {
                $missing[] = 'Provinsi domisili belum diisi.';
                $suggestions[] = 'Pilih provinsi domisili Anda di Profil Akademik.';
                $mandatoryFailed = true;
            } else {
                $studentProvince = mb_strtolower(trim($profile->province));
                $matchedProvince = collect($allowedProvinces)->contains(
                    fn ($p) => mb_strtolower(trim($p)) === $studentProvince
                );

                if ($matchedProvince) {
                    $passed[] = "Domisili provinsi sesuai ({$profile->province})";
                    $earnedScore += $weights['province'];
                } else {
                    $failed[] = 'Khusus pelamar dari provinsi: ' . implode(', ', $allowedProvinces);
                    $mandatoryFailed = true;
                }
            }
        } else {
            $passed[] = 'Terbuka untuk seluruh provinsi di Indonesia';
            $earnedScore += $weights['province'];
        }

        // 5. Financial / Achievement Requirement
        $finReq = $requirement?->financial_requirement ?? 'any';
        if ($finReq === 'kurang_mampu') {
            if ($profile->is_underprivileged || $profile->financial_status === 'kurang_mampu') {
                $passed[] = 'Memenuhi kriteria prioritas ekonomi / afirmasi';
                $earnedScore += $weights['financial'];
            } else {
                $failed[] = 'Diutamakan bagi pelamar dari keluarga prasejahtera / SKTM';
                $mandatoryFailed = true;
            }
        } elseif ($finReq === 'daerah_terpencil') {
            if ($profile->is_remote_area) {
                $passed[] = 'Memenuhi kriteria wilayah 3T / daerah terpencil';
                $earnedScore += $weights['financial'];
            } else {
                $failed[] = 'Diutamakan untuk pelamar dari daerah 3T / terpencil';
                $mandatoryFailed = true;
            }
        } elseif ($finReq === 'berprestasi') {
            if ($profile->has_achievements || $profile->achievements()->exists()) {
                $passed[] = 'Memiliki rekam jejak prestasi akademik/non-akademik';
                $earnedScore += $weights['financial'];
            } else {
                $suggestions[] = 'Tambahkan daftar prestasi atau sertifikat lomba Anda untuk meningkatkan peluang lolos.';
                // Optional boost: does not fail mandatory eligibility, but reduces optional score
                $earnedScore += ($weights['financial'] * 0.4);
            }
        } else {
            $earnedScore += $weights['financial'];
        }

        $percentage = (int) round(($earnedScore / $totalWeight) * 100);
        $percentage = max(0, min(100, $percentage));
        $isEligible = !$mandatoryFailed && empty($failed);

        return EligibilityCheck::updateOrCreate(
            ['user_id' => $user->id, 'scholarship_id' => $scholarship->id],
            [
                'match_percentage' => $percentage,
                'is_eligible' => $isEligible,
                'criteria_passed' => $passed,
                'criteria_failed' => $failed,
                'missing_info' => $missing,
                'improvement_suggestions' => $suggestions,
                'checked_at' => now(),
            ]
        );
    }
}
