<?php

use App\Http\Controllers\Admin\AkunRoleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ImportPMBController;
use App\Http\Controllers\Admin\JadwalPemeriksaanController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PemeriksaanKesehatanController;
use App\Http\Controllers\Admin\PeriodePMBController;
use App\Http\Controllers\Admin\PesertaController;
use App\Http\Controllers\Admin\VerifikasiBuktiPemeriksaanController;
use App\Http\Controllers\Admin\VerifikasiPembayaranController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Dokter\PemeriksaanController as DokterPemeriksaanController;
use App\Http\Controllers\Fakultas\DashboardController as FakultasDashboardController;
use App\Http\Controllers\Fakultas\LaporanController as FakultasLaporanController;
use App\Http\Controllers\Mahasiswa\BuktiPemeriksaanController;
use App\Http\Controllers\Mahasiswa\DashboardController;
use App\Http\Controllers\Mahasiswa\PembayaranController;
use App\Http\Controllers\Mahasiswa\PemeriksaanController;
use App\Http\Controllers\Mahasiswa\PendaftaranPemeriksaanController;
use App\Http\Controllers\Mahasiswa\Srq20Controller;
use App\Http\Controllers\PetugasKsr\PemeriksaanController as PetugasKsrPemeriksaanController;
use App\Http\Controllers\Prodi\DashboardController as ProdiDashboardController;
use App\Http\Controllers\Prodi\LaporanController as ProdiLaporanController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::inertia('/', 'auth/login')->name('home');

Route::get('/account-inactive', function (Request $request) {
    abort_unless($request->user()?->status_akun === 'nonaktif', 404);

    return Inertia::render('auth/account-inactive');
})->middleware('auth')->name('account.inactive');

Route::get('/mahasiswa/profile-incomplete', function (Request $request) {
    $user = $request->user();
    abort_unless(
        $user?->hasRole('mahasiswa') && ! $user->profilMahasiswa()->exists(),
        404,
    );

    return Inertia::render('mahasiswa/profile-incomplete');
})->middleware('auth')->name('mahasiswa.profile-incomplete');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardRedirectController::class)->name('dashboard');
});

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
    });

Route::middleware(['auth', 'role:mahasiswa'])
    ->prefix('mahasiswa')
    ->name('mahasiswa.')
    ->group(function () {
        Route::get('/pendaftaran-pemeriksaan', [
            PendaftaranPemeriksaanController::class,
            'create',
        ])->name('pendaftaran-pemeriksaan.create');

        Route::post('/pendaftaran-pemeriksaan', [
            PendaftaranPemeriksaanController::class,
            'store',
        ])->name('pendaftaran-pemeriksaan.store');

        Route::get('/pembayaran', [PembayaranController::class, 'index'])
            ->name('pembayaran.index');
        Route::get('/pembayaran/upload', [PembayaranController::class, 'create'])
            ->name('pembayaran.create');
        Route::post('/pembayaran/upload', [PembayaranController::class, 'store'])
            ->name('pembayaran.store');
        Route::get('/pembayaran/bukti', [PembayaranController::class, 'bukti'])
            ->name('pembayaran.bukti');
        Route::get('/jadwal-pemeriksaan', [PemeriksaanController::class, 'jadwal'])
            ->name('jadwal-pemeriksaan');
        Route::get('/riwayat-pemeriksaan', [PemeriksaanController::class, 'riwayat'])
            ->name('riwayat-pemeriksaan');
        Route::get('/srq20', [Srq20Controller::class, 'create'])
            ->name('srq20.create');
        Route::post('/srq20', [Srq20Controller::class, 'store'])
            ->name('srq20.store');
        Route::get('/bukti-pemeriksaan/upload', [BuktiPemeriksaanController::class, 'create'])
            ->name('bukti-pemeriksaan.create');
        Route::post('/bukti-pemeriksaan/upload', [BuktiPemeriksaanController::class, 'store'])
            ->name('bukti-pemeriksaan.store');
        Route::get('/bukti-pemeriksaan/{bukti}/download', [BuktiPemeriksaanController::class, 'download'])
            ->name('bukti-pemeriksaan.download');
    });

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/pemeriksaan-kesehatan', [PemeriksaanKesehatanController::class, 'index'])
            ->name('pemeriksaan-kesehatan.index');
        Route::patch('/pemeriksaan-kesehatan/{examination}', [PemeriksaanKesehatanController::class, 'update'])
            ->name('pemeriksaan-kesehatan.update');
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');
        Route::post('/laporan', [LaporanController::class, 'store'])
            ->name('laporan.store');
        Route::get('/laporan/{report}/download', [LaporanController::class, 'download'])
            ->name('laporan.download');

        Route::get('/akun-role', [AkunRoleController::class, 'index'])
            ->name('akun-role.index');
        Route::patch('/akun-role/{account}', [AkunRoleController::class, 'update'])
            ->name('akun-role.update');

        Route::get('/peserta', [PesertaController::class, 'index'])
            ->name('peserta.index');
        Route::post('/peserta', [PesertaController::class, 'store'])
            ->name('peserta.store');
        Route::patch('/peserta/{participant}', [PesertaController::class, 'update'])
            ->name('peserta.update');
        Route::delete('/peserta/{participant}', [PesertaController::class, 'destroy'])
            ->name('peserta.destroy');
        Route::get('/import-pmb', [ImportPMBController::class, 'create'])
            ->name('import-pmb.create');
        Route::post('/import-pmb', [ImportPMBController::class, 'store'])
            ->name('import-pmb.store');

        Route::get('/periode-pmb', [PeriodePMBController::class, 'index'])
            ->name('periode-pmb.index');
        Route::post('/periode-pmb', [PeriodePMBController::class, 'store'])
            ->name('periode-pmb.store');
        Route::patch('/periode-pmb/{period}', [PeriodePMBController::class, 'update'])
            ->name('periode-pmb.update');
        Route::delete('/periode-pmb/{period}', [PeriodePMBController::class, 'destroy'])
            ->name('periode-pmb.destroy');

        Route::get('/jadwal-pemeriksaan', [JadwalPemeriksaanController::class, 'index'])
            ->name('jadwal-pemeriksaan.index');
        Route::post('/jadwal-pemeriksaan', [JadwalPemeriksaanController::class, 'store'])
            ->name('jadwal-pemeriksaan.store');
        Route::patch('/jadwal-pemeriksaan/{schedule}', [JadwalPemeriksaanController::class, 'update'])
            ->name('jadwal-pemeriksaan.update');
        Route::delete('/jadwal-pemeriksaan/{schedule}', [JadwalPemeriksaanController::class, 'destroy'])
            ->name('jadwal-pemeriksaan.destroy');
        Route::patch('/pendaftaran-pemeriksaan/{registration}/jadwal', [JadwalPemeriksaanController::class, 'assign'])
            ->name('pendaftaran-pemeriksaan.jadwal');

        Route::get('/verifikasi-pembayaran', [VerifikasiPembayaranController::class, 'index'])
            ->name('verifikasi-pembayaran.index');
        Route::patch('/pembayaran/{payment}', [VerifikasiPembayaranController::class, 'update'])
            ->name('pembayaran.update');
        Route::get('/pembayaran/{payment}/bukti', [VerifikasiPembayaranController::class, 'bukti'])
            ->name('pembayaran.bukti');

        Route::get('/verifikasi-bukti-pemeriksaan', [VerifikasiBuktiPemeriksaanController::class, 'index'])
            ->name('verifikasi-bukti-pemeriksaan.index');
        Route::patch('/bukti-pemeriksaan/{proof}', [VerifikasiBuktiPemeriksaanController::class, 'update'])
            ->name('bukti-pemeriksaan.update');
        Route::get('/bukti-pemeriksaan/{proof}/download', [VerifikasiBuktiPemeriksaanController::class, 'download'])
            ->name('bukti-pemeriksaan.download');
    });

Route::middleware(['auth', 'role:petugas_ksr'])
    ->prefix('petugas-ksr')
    ->name('petugas-ksr.')
    ->group(function () {
        Route::get('/dashboard', [PetugasKsrPemeriksaanController::class, 'dashboard'])
            ->name('dashboard');
        Route::get('/pemeriksaan', [PetugasKsrPemeriksaanController::class, 'index'])
            ->name('pemeriksaan.index');
        Route::get('/pemeriksaan/{registration}', [PetugasKsrPemeriksaanController::class, 'edit'])
            ->name('pemeriksaan.edit');
        Route::put('/pemeriksaan/{registration}', [PetugasKsrPemeriksaanController::class, 'update'])
            ->name('pemeriksaan.update');
    });

Route::middleware(['auth', 'role:dokter'])
    ->prefix('dokter')
    ->name('dokter.')
    ->group(function () {
        Route::get('/dashboard', [DokterPemeriksaanController::class, 'dashboard'])
            ->name('dashboard');
        Route::get('/pemeriksaan', [DokterPemeriksaanController::class, 'index'])
            ->name('pemeriksaan.index');
        Route::get('/pemeriksaan/{examination}', [DokterPemeriksaanController::class, 'show'])
            ->name('pemeriksaan.show');
        Route::put('/pemeriksaan/{examination}/evaluasi', [DokterPemeriksaanController::class, 'update'])
            ->name('pemeriksaan.evaluasi.update');
    });

Route::middleware(['auth', 'role:fakultas'])
    ->prefix('fakultas')
    ->name('fakultas.')
    ->group(function () {
        Route::get('/dashboard', [FakultasDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/laporan/export', [FakultasLaporanController::class, 'export'])
            ->name('laporan.export');
        Route::get('/laporan', [FakultasLaporanController::class, 'index'])
            ->name('laporan.index');
    });

Route::middleware(['auth', 'role:prodi'])
    ->prefix('prodi')
    ->name('prodi.')
    ->group(function () {
        Route::get('/dashboard', [ProdiDashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/laporan/export', [ProdiLaporanController::class, 'export'])
            ->name('laporan.export');
        Route::get('/laporan', [ProdiLaporanController::class, 'index'])
            ->name('laporan.index');
    });
require __DIR__.'/settings.php';
