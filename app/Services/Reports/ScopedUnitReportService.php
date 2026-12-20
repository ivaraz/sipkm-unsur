<?php

namespace App\Services\Reports;

use App\Models\ProfilMahasiswa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ScopedUnitReportService
{
    /**
     * @param  list<int>  $studyIds
     * @param  array{tanggal_mulai?: string|null, tanggal_selesai?: string|null, id_periode?: string|null}  $filters
     * @return Builder<ProfilMahasiswa>
     */
    public function query(array $studyIds, array $filters): Builder
    {
        return ProfilMahasiswa::query()
            ->with([
                'user',
                'programStudi.fakultas',
                'periode',
                'pembayaran',
                'pendaftaranPemeriksaan.pemeriksaan.evaluasiDokter',
                'pendaftaranPemeriksaan.pemeriksaan.srq20',
                'pendaftaranPemeriksaan.pemeriksaan.hasilSPK',
            ])
            ->whereIn('id_prodi', $studyIds)
            ->when(
                ! empty($filters['tanggal_mulai']),
                fn (Builder $query) => $query->whereHas(
                    'pendaftaranPemeriksaan',
                    fn (Builder $registration) => $registration->whereDate(
                        'tanggal_pendaftaran',
                        '>=',
                        $filters['tanggal_mulai'],
                    ),
                ),
            )
            ->when(
                ! empty($filters['tanggal_selesai']),
                fn (Builder $query) => $query->whereHas(
                    'pendaftaranPemeriksaan',
                    fn (Builder $registration) => $registration->whereDate(
                        'tanggal_pendaftaran',
                        '<=',
                        $filters['tanggal_selesai'],
                    ),
                ),
            )
            ->when(
                ! empty($filters['id_periode']),
                fn (Builder $query) => $query->where('id_periode', $filters['id_periode']),
            );
    }

    /**
     * @param  Builder<ProfilMahasiswa>  $query
     * @return array<string, int>
     */
    public function summary(Builder $query): array
    {
        return [
            'peserta' => (clone $query)->count(),
            'pembayaran_menunggu' => (clone $query)->whereHas(
                'pembayaran',
                fn (Builder $payment) => $payment->where('status_pembayaran', 'menunggu'),
            )->count(),
            'pembayaran_tervalidasi' => (clone $query)->whereHas(
                'pembayaran',
                fn (Builder $payment) => $payment->where('status_pembayaran', 'tervalidasi'),
            )->count(),
            'pembayaran_ditolak' => (clone $query)->whereHas(
                'pembayaran',
                fn (Builder $payment) => $payment->where('status_pembayaran', 'ditolak'),
            )->count(),
            'pendaftaran' => (clone $query)->whereHas('pendaftaranPemeriksaan')->count(),
            'pemeriksaan' => (clone $query)->whereHas('pendaftaranPemeriksaan.pemeriksaan')->count(),
            'evaluasi_dokter' => (clone $query)
                ->whereHas('pendaftaranPemeriksaan.pemeriksaan.evaluasiDokter')
                ->count(),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function record(ProfilMahasiswa $profile): array
    {
        $registration = $profile->pendaftaranPemeriksaan;
        $examination = $registration?->pemeriksaan;

        return [
            'nomor_register' => $profile->nomor_register,
            'nama' => $profile->user->name,
            'program_studi' => $profile->programStudi?->nama_prodi ?? '-',
            'fakultas' => $profile->programStudi?->fakultas?->nama_fakultas ?? '-',
            'periode' => $profile->periode?->nama_periode ?? '-',
            'status_pembayaran' => $profile->pembayaran?->status_pembayaran ?? 'belum',
            'status_pendaftaran' => $registration?->status_pendaftaran ?? 'belum',
            'status_srq20' => $examination?->srq20?->status_screening ?? 'belum',
            'hasil_spk' => $examination?->hasilSPK?->kategori_kondisi ?? '-',
            'evaluasi_dokter' => $examination?->evaluasiDokter ? 'Ada' : 'Belum',
        ];
    }

    /**
     * @param  Builder<ProfilMahasiswa>  $query
     */
    public function download(Builder $query, string $unit): StreamedResponse
    {
        return response()->streamDownload(function () use ($query) {
            $output = fopen('php://output', 'w');
            fputcsv($output, [
                'Nomor Register',
                'Nama',
                'Program Studi',
                'Fakultas',
                'Periode',
                'Pembayaran',
                'Pendaftaran',
                'SRQ-20',
                'Hasil SPK',
                'Evaluasi Dokter',
            ]);

            $query->chunkById(500, function (Collection $profiles) use ($output) {
                foreach ($profiles as $profile) {
                    $record = $this->record($profile);
                    fputcsv($output, array_values($record));
                }
            }, 'id_profil_mhs');

            fclose($output);
        }, "laporan-{$unit}-".now()->format('Ymd').'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
