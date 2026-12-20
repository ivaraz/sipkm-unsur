<?php

namespace Database\Seeders;

use App\Models\BuktiPemeriksaan;
use App\Models\EvaluasiDokter;
use App\Models\JadwalPemeriksaan;
use App\Models\JawabanSRQ20;
use App\Models\Laporan;
use App\Models\Pembayaran;
use App\Models\PemeriksaanKesehatan;
use App\Models\PeriodePMB;
use App\Models\PendaftaranPemeriksaan;
use App\Models\ProfilMahasiswa;
use App\Models\SRQ20;
use App\Models\User;
use App\Models\VerifikasiPemeriksaan;
use App\Services\SPK\MamdaniSPKService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class OperationalDataSeeder extends Seeder
{
    private const DEMO_FILE_PATH = 'seeder/demo-bukti.txt';

    public function run(): void
    {
        DB::transaction(function (): void {
            $admin = User::query()->where('email', 'admin@unsur.ac.id')->firstOrFail();
            $petugas = User::query()->where('email', 'petugas.ksr@unsur.ac.id')->firstOrFail();
            $dokter = User::query()->where('email', 'dokter@unsur.ac.id')->firstOrFail();
            $periode = PeriodePMB::query()->orderBy('id_periode')->firstOrFail();
            $profiles = ProfilMahasiswa::query()->orderBy('id_profil_mhs')->get();

            if ($profiles->isEmpty()) {
                throw new RuntimeException('Seed mahasiswa profiles before seeding operational data.');
            }

            $jadwal = $this->seedSchedules($admin, $periode);
            $this->ensureDemoFile();

            $validatedPaymentIndex = 0;
            $completedExamIndex = 0;

            foreach ($profiles as $profileIndex => $profile) {
                $schedule = $jadwal[$profileIndex % count($jadwal)];
                $paymentStatus = match ($profileIndex % 3) {
                    0 => 'tervalidasi',
                    1 => 'menunggu',
                    default => 'ditolak',
                };
                $tanggalPembayaran = Carbon::parse($schedule->tanggal_pemeriksaan)
                    ->subDays(14)
                    ->toDateString();

                Pembayaran::updateOrCreate(
                    ['id_profil_mhs' => $profile->id_profil_mhs],
                    [
                        'id_user_admin' => $paymentStatus === 'menunggu' ? null : $admin->id_user,
                        'jumlah_pembayaran' => 2500000,
                        'tanggal_pembayaran' => $tanggalPembayaran,
                        'metode_pembayaran' => 'transfer_bank',
                        'status_pembayaran' => $paymentStatus,
                        'bukti_pembayaran' => self::DEMO_FILE_PATH,
                        'catatan' => $paymentStatus === 'ditolak'
                            ? 'Data dummy untuk pengujian; bukan bukti pembayaran sebenarnya.'
                            : null,
                    ],
                );

                if ($paymentStatus !== 'tervalidasi') {
                    continue;
                }

                $registrationStatus = match ($validatedPaymentIndex % 4) {
                    0 => 'menunggu',
                    1 => 'terjadwal',
                    2 => 'selesai',
                    default => 'dibatalkan',
                };
                $requiresSchedule = in_array($registrationStatus, ['terjadwal', 'selesai'], true);
                $isExternal = $registrationStatus === 'selesai'
                    && intdiv($validatedPaymentIndex, 4) % 2 === 0;

                $registration = PendaftaranPemeriksaan::updateOrCreate(
                    ['id_profil_mhs' => $profile->id_profil_mhs],
                    [
                        'id_jadwal' => $requiresSchedule ? $schedule->id_jadwal : null,
                        'metode_pemeriksaan' => $isExternal ? 'klinik_luar' : 'klinik_unsur',
                        'tanggal_pendaftaran' => Carbon::parse($schedule->tanggal_pemeriksaan)
                            ->subDays(7)
                            ->toDateString(),
                        'status_pendaftaran' => $registrationStatus,
                    ],
                );

                if ($registrationStatus === 'selesai') {
                    $height = 155 + ($completedExamIndex % 25);
                    $weight = 50 + ($completedExamIndex % 25);
                    $systolic = 110 + ($completedExamIndex % 25);
                    $diastolic = 70 + ($completedExamIndex % 15);
                    $bmi = round($weight / (($height / 100) ** 2), 2);

                    $examination = PemeriksaanKesehatan::updateOrCreate(
                        ['id_pendaftaran' => $registration->id_pendaftaran],
                        [
                            'id_user_petugas' => $isExternal ? null : $petugas->id_user,
                            'tanggal_pemeriksaan' => $schedule->tanggal_pemeriksaan,
                            'tinggi_badan' => $isExternal ? null : $height,
                            'berat_badan' => $isExternal ? null : $weight,
                            'imt' => $isExternal ? null : $bmi,
                            'tekanan_darah' => $isExternal ? null : "{$systolic}/{$diastolic}",
                            'tekanan_sistolik' => $isExternal ? null : $systolic,
                            'tekanan_diastolik' => $isExternal ? null : $diastolic,
                        ],
                    );

                    $yesAnswers = ($completedExamIndex * 3) % 11;
                    $srq = SRQ20::updateOrCreate(
                        ['id_pemeriksaan' => $examination->id_pemeriksaan],
                        [
                            'tanggal_pengisian' => $schedule->tanggal_pemeriksaan,
                            'total_skor' => $yesAnswers,
                            'status_screening' => $yesAnswers >= 5 ? 'terindikasi' : 'tidak_terindikasi',
                        ],
                    );

                    for ($question = 1; $question <= 20; $question++) {
                        $answer = $question <= $yesAnswers ? 'ya' : 'tidak';

                        JawabanSRQ20::updateOrCreate(
                            [
                                'id_srq' => $srq->id_srq,
                                'no_pertanyaan' => $question,
                            ],
                            [
                                'jawaban' => $answer,
                                'skor' => $answer === 'ya' ? 1 : 0,
                            ],
                        );
                    }

                    app(MamdaniSPKService::class)->recalculate($examination);

                    if ($isExternal) {
                        BuktiPemeriksaan::updateOrCreate(
                            [
                                'id_pemeriksaan' => $examination->id_pemeriksaan,
                                'nama_file' => 'bukti-dummy.txt',
                            ],
                            [
                                'file_path' => self::DEMO_FILE_PATH,
                                'tanggal_upload' => $schedule->tanggal_pemeriksaan,
                                'keterangan' => 'Dokumen dummy untuk pengujian alur aplikasi.',
                            ],
                        );

                        VerifikasiPemeriksaan::updateOrCreate(
                            [
                                'id_pemeriksaan' => $examination->id_pemeriksaan,
                                'id_user' => $admin->id_user,
                            ],
                            [
                                'tanggal_verifikasi' => Carbon::parse($schedule->tanggal_pemeriksaan)
                                    ->setTime(9, 0)
                                    ->toDateTimeString(),
                                'status_verifikasi' => 'diterima',
                                'catatan' => 'Verifikasi data dummy.',
                            ],
                        );
                    }

                    EvaluasiDokter::updateOrCreate(
                        ['id_pemeriksaan' => $examination->id_pemeriksaan],
                        [
                            'id_user_dokter' => $dokter->id_user,
                            'tanggal_evaluasi' => $schedule->tanggal_pemeriksaan,
                            'kesimpulan' => 'Sehat',
                            'catatan' => 'Data simulasi untuk pengujian aplikasi.',
                            'rekomendasi_tindak_lanjut' => null,
                        ],
                    );

                    $completedExamIndex++;
                }

                $validatedPaymentIndex++;
            }

            $this->seedReports($admin);
        });
    }

    /**
     * @return list<JadwalPemeriksaan>
     */
    private function seedSchedules(User $admin, PeriodePMB $periode): array
    {
        $dates = [
            Carbon::parse($periode->tanggal_mulai)->addDays(30),
            Carbon::parse($periode->tanggal_mulai)->addDays(37),
            Carbon::parse($periode->tanggal_mulai)->addDays(44),
        ];
        $times = ['08:00:00', '10:00:00', '13:00:00'];
        $schedules = [];

        foreach ($dates as $index => $date) {
            $schedule = JadwalPemeriksaan::query()
                ->where('id_periode', $periode->id_periode)
                ->whereDate('tanggal_pemeriksaan', $date->toDateString())
                ->whereTime('jam', $times[$index])
                ->where('lokasi', 'Klinik Kampus UNSUR')
                ->first();

            $schedules[] = $schedule ?? JadwalPemeriksaan::create([
                'id_user_admin' => $admin->id_user,
                'id_periode' => $periode->id_periode,
                'tanggal_pemeriksaan' => $date->toDateString(),
                'jam' => $times[$index],
                'lokasi' => 'Klinik Kampus UNSUR',
            ]);
        }

        return $schedules;
    }

    private function seedReports(User $admin): void
    {
        foreach (['keseluruhan', 'periode_pmb', 'fakultas', 'program_studi'] as $reportType) {
            $report = Laporan::query()
                ->where('id_user', $admin->id_user)
                ->where('jenis_laporan', $reportType)
                ->whereDate('tanggal_mulai', '2026-01-01')
                ->whereDate('tanggal_selesai', '2026-03-31')
                ->first();

            $data = [
                'id_user' => $admin->id_user,
                'jenis_laporan' => $reportType,
                'tanggal_mulai' => '2026-01-01',
                'tanggal_selesai' => '2026-03-31',
                'tanggal_dibuat' => now()->toDateString(),
                'file_laporan' => null,
            ];

            if ($report === null) {
                Laporan::create($data);
            } else {
                $report->update($data);
            }
        }
    }

    private function ensureDemoFile(): void
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::DEMO_FILE_PATH)
            && ! $disk->put(self::DEMO_FILE_PATH, 'DOKUMEN DUMMY - BUKAN BUKTI PEMBAYARAN ATAU PEMERIKSAAN SEBENARNYA.')) {
            throw new RuntimeException('Unable to write the sample document used by the operational seeder.');
        }
    }
}
