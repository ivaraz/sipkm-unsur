import { Head, Link, useForm } from "@inertiajs/react";
import { ArrowLeft, Download, FileUp, Upload } from "lucide-react";

interface Option {
    id_periode: number;
    nama_periode: string;
    tahun: number;
}

interface ProgramStudy {
    id_prodi: number;
    nama_prodi: string;
    jenjang: string;
}

interface Props {
    periods: Option[];
    programStudies: ProgramStudy[];
}

export default function ImportPMB({ periods, programStudies }: Props) {
    const form = useForm<{ id_periode: string; file: File | null }>({
        id_periode: periods[0]?.id_periode.toString() ?? "",
        file: null,
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.post("/admin/import-pmb");
    };

    const template = [
        "name,username,email,password,id_prodi,nomor_register,nomor_ktp,nisn,jenis_kelamin,tempat_lahir,tanggal_lahir,alamat,nomor_telepon",
        "Contoh Mahasiswa,mahasiswa1,mahasiswa1@example.com,password123,1,REG2026-0002,3201010101010002,0098765433,laki-laki,Cianjur,2005-01-01,\"Jl. Contoh 1\",081234567891",
    ].join("\n");

    const downloadTemplate = () => {
        const blob = new Blob([template], { type: "text/csv;charset=utf-8" });
        const url = URL.createObjectURL(blob);
        const link = document.createElement("a");
        link.href = url;
        link.download = "template-pmb.csv";
        link.click();
        URL.revokeObjectURL(url);
    };

    return (
        <>
            <Head title="Import Data PMB" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/admin/peserta" className="inline-flex items-center gap-3 text-xl font-bold text-[#93000A]">
                        <img src="/assets/logo_unsur.png" alt="Logo Universitas Suryakancana" className="size-10 object-contain" />
                        SiPKM Admin
                    </Link>
                </header>
                <main className="mx-auto w-full max-w-[1000px] px-5 py-8 md:px-10">
                    <Link href="/admin/peserta" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                        <ArrowLeft size={16} />Kembali ke peserta
                    </Link>
                    <h1 className="mt-3 text-2xl font-bold">Import Data PMB</h1>
                    <p className="mt-1 text-sm text-slate-500">Impor peserta PMB dari CSV menggunakan akun mahasiswa secara atomik.</p>

                    <form onSubmit={submit} className="mt-6 rounded-xl border bg-white p-5">
                        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <label className="text-sm font-semibold">
                                Periode PMB
                                <select
                                    value={form.data.id_periode}
                                    onChange={(event) => form.setData("id_periode", event.target.value)}
                                    className="mt-2 w-full rounded-lg border bg-white px-3 py-2.5 text-sm"
                                    required
                                >
                                    {periods.map((period) => (
                                        <option key={period.id_periode} value={period.id_periode}>
                                            {period.nama_periode} {period.tahun}
                                        </option>
                                    ))}
                                </select>
                                {form.errors.id_periode && <span className="mt-1 block text-xs text-red-600">{form.errors.id_periode}</span>}
                            </label>

                            <div className="flex items-end">
                                <button type="button" onClick={downloadTemplate} className="inline-flex w-full items-center justify-center gap-2 rounded-lg border px-4 py-2.5 text-sm font-semibold text-[#93000A]">
                                    <Download size={16} />Unduh template CSV
                                </button>
                            </div>
                        </div>

                        <label htmlFor="csv-file" className="mt-5 block text-sm font-semibold">
                            File CSV
                            <span className="mt-2 flex min-h-40 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed px-5 text-center">
                                <FileUp size={28} className="text-[#B5000B]" />
                                <span className="mt-2 text-sm font-semibold">{form.data.file?.name ?? "Pilih file CSV"}</span>
                                <span className="mt-1 text-xs text-slate-500">Maksimal 5 MB; seluruh baris diverifikasi sebelum disimpan.</span>
                            </span>
                        </label>
                        <input
                            id="csv-file"
                            type="file"
                            accept=".csv,.txt,text/csv,text/plain"
                            className="sr-only"
                            onChange={(event) => form.setData("file", event.target.files?.[0] ?? null)}
                        />
                        {form.errors.file && <p className="mt-2 text-sm text-red-600">{typeof form.errors.file === "string" ? form.errors.file : "File CSV tidak valid."}</p>}

                        <div className="mt-6 flex justify-end">
                            <button type="submit" disabled={form.processing || !form.data.file} className="inline-flex items-center gap-2 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                                <Upload size={16} />{form.processing ? "Mengimpor..." : "Impor peserta"}
                            </button>
                        </div>
                    </form>

                    <section className="mt-5 rounded-xl border bg-white p-5">
                        <h2 className="font-bold">Daftar program studi</h2>
                        <p className="mt-1 text-xs text-slate-500">Gunakan `id_prodi` pada kolom CSV.</p>
                        <div className="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-2">
                            {programStudies.map((program) => (
                                <div key={program.id_prodi} className="rounded-lg border px-3 py-2 text-sm">
                                    <strong>{program.id_prodi}</strong> — {program.nama_prodi} ({program.jenjang})
                                </div>
                            ))}
                        </div>
                    </section>
                </main>
            </div>
        </>
    );
}
