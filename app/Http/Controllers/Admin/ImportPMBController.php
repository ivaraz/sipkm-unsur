<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportPMBRequest;
use App\Models\PeriodePMB;
use App\Models\ProfilMahasiswa;
use App\Models\ProgramStudi;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;

class ImportPMBController extends Controller
{
    public function create()
    {
        return Inertia::render('admin/import-pmb', [
            'periods' => PeriodePMB::orderByDesc('tahun')->get(['id_periode', 'nama_periode', 'tahun']),
            'programStudies' => ProgramStudi::orderBy('nama_prodi')->get(['id_prodi', 'nama_prodi', 'jenjang']),
        ]);
    }

    public function store(ImportPMBRequest $request)
    {
        $validated = $request->validated();
        $path = $request->file('file')->getRealPath();
        $handle = fopen($path, 'r');

        abort_if($handle === false, 422, 'File CSV tidak dapat dibaca.');

        $headers = fgetcsv($handle, 0, ',', '"', '\\');
        if ($headers === false) {
            fclose($handle);
            throw ValidationException::withMessages(['file' => 'File CSV kosong.']);
        }

        $headers = array_map(fn ($header) => strtolower(trim((string) $header)), $headers);
        $requiredHeaders = [
            'name',
            'username',
            'email',
            'password',
            'id_prodi',
            'nomor_register',
            'nomor_ktp',
            'nisn',
            'jenis_kelamin',
            'tempat_lahir',
            'tanggal_lahir',
            'alamat',
            'nomor_telepon',
        ];
        $missingHeaders = array_values(array_diff($requiredHeaders, $headers));

        if ($missingHeaders !== []) {
            fclose($handle);
            throw ValidationException::withMessages([
                'file' => 'Header CSV tidak lengkap: '.implode(', ', $missingHeaders),
            ]);
        }

        $rows = [];
        $rowNumber = 1;
        while (($row = fgetcsv($handle, 0, ',', '"', '\\')) !== false) {
            $rowNumber++;
            if (count(array_filter($row, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }
            $rows[] = array_combine($headers, array_pad($row, count($headers), ''));
        }
        fclose($handle);

        if ($rows === []) {
            throw ValidationException::withMessages(['file' => 'Tidak ada data peserta pada file CSV.']);
        }

        $errors = [];
        $seenRegisters = [];
        $seenEmails = [];

        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $requiredValues = ['name', 'username', 'email', 'password', 'id_prodi', 'nomor_register', 'nomor_ktp', 'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat', 'nomor_telepon'];
            foreach ($requiredValues as $field) {
                if (trim((string) ($row[$field] ?? '')) === '') {
                    $errors[] = "Baris {$line}: {$field} wajib diisi.";
                }
            }

            if (! filter_var($row['email'] ?? '', FILTER_VALIDATE_EMAIL)) {
                $errors[] = "Baris {$line}: email tidak valid.";
            }
            if (! preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) ($row['tanggal_lahir'] ?? '')) || strtotime($row['tanggal_lahir']) === false) {
                $errors[] = "Baris {$line}: tanggal_lahir harus format YYYY-MM-DD.";
            }
            if (! in_array($row['jenis_kelamin'] ?? '', ['laki-laki', 'perempuan'], true)) {
                $errors[] = "Baris {$line}: jenis_kelamin harus laki-laki atau perempuan.";
            }
            if (! ProgramStudi::whereKey($row['id_prodi'] ?? null)->exists()) {
                $errors[] = "Baris {$line}: id_prodi tidak ditemukan.";
            }
            if (strlen((string) ($row['password'] ?? '')) < 8) {
                $errors[] = "Baris {$line}: password minimal 8 karakter.";
            }

            $register = trim((string) ($row['nomor_register'] ?? ''));
            $email = strtolower(trim((string) ($row['email'] ?? '')));
            $username = trim((string) ($row['username'] ?? ''));
            $ktp = trim((string) ($row['nomor_ktp'] ?? ''));
            $nisn = trim((string) ($row['nisn'] ?? ''));
            if ($register !== '') {
                if (isset($seenRegisters[$register]) || ProfilMahasiswa::where('nomor_register', $register)->exists()) {
                    $errors[] = "Baris {$line}: nomor_register {$register} sudah digunakan.";
                }
                $seenRegisters[$register] = true;
            }
            if ($email !== '') {
                if (isset($seenEmails[$email]) || User::where('email', $email)->exists()) {
                    $errors[] = "Baris {$line}: email {$email} sudah digunakan.";
                }
                $seenEmails[$email] = true;
            }
            if ($username !== '' && (isset($seenEmails['username:'.$username]) || User::where('username', $username)->exists())) {
                $errors[] = "Baris {$line}: username {$username} sudah digunakan.";
            } elseif ($username !== '') {
                $seenEmails['username:'.$username] = true;
            }
            if ($ktp !== '' && ProfilMahasiswa::where('nomor_ktp', $ktp)->exists()) {
                $errors[] = "Baris {$line}: nomor_ktp {$ktp} sudah digunakan.";
            }
            if ($nisn !== '' && ProfilMahasiswa::where('nisn', $nisn)->exists()) {
                $errors[] = "Baris {$line}: NISN {$nisn} sudah digunakan.";
            }
        }

        if ($errors !== []) {
            throw ValidationException::withMessages(['file' => $errors]);
        }

        DB::transaction(function () use ($rows, $validated) {
            foreach ($rows as $row) {
                $participant = User::create([
                    'name' => trim($row['name']),
                    'username' => trim($row['username']),
                    'email' => trim($row['email']),
                    'password' => Hash::make($row['password']),
                    'status_akun' => 'aktif',
                ]);
                $participant->assignRole('mahasiswa');

                ProfilMahasiswa::create([
                    'id_user' => $participant->id_user,
                    'id_prodi' => (int) $row['id_prodi'],
                    'id_periode' => (int) $validated['id_periode'],
                    'nomor_register' => trim($row['nomor_register']),
                    'nomor_ktp' => trim($row['nomor_ktp']),
                    'nisn' => trim($row['nisn']) !== '' ? trim($row['nisn']) : null,
                    'jenis_kelamin' => $row['jenis_kelamin'],
                    'tempat_lahir' => trim($row['tempat_lahir']),
                    'tanggal_lahir' => $row['tanggal_lahir'],
                    'alamat' => trim($row['alamat']),
                    'nomor_telepon' => trim($row['nomor_telepon']),
                ]);
            }
        });

        return redirect()
            ->route('admin.peserta.index')
            ->with('success', count($rows).' peserta PMB berhasil diimpor.');
    }
}
