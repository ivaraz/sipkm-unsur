import { Head, Link, useForm } from "@inertiajs/react";
import { ArrowLeft, Ruler, Weight } from "lucide-react";
import { toast } from "sonner";

interface Props {
    registration: {
        id: number;
        nama: string;
        nomor_register: string;
        program_studi: string;
        metode_pemeriksaan: "klinik_unsur" | "klinik_luar";
        status_pendaftaran: string;
        jadwal: { tanggal: string; jam: string; lokasi: string } | null;
    };
    pemeriksaan: {
        tanggal_pemeriksaan: string | null;
        tinggi_badan: string | null;
        berat_badan: string | null;
        tekanan_darah: string | null;
        tekanan_sistolik: number | null;
        tekanan_diastolik: number | null;
    } | null;
    today: string;
}

export default function PemeriksaanEdit({ registration, pemeriksaan, today }: Props) {
    const form = useForm({
        tanggal_pemeriksaan: pemeriksaan?.tanggal_pemeriksaan ?? today,
        tinggi_badan: pemeriksaan?.tinggi_badan ?? "",
        berat_badan: pemeriksaan?.berat_badan ?? "",
        tekanan_sistolik: pemeriksaan?.tekanan_sistolik?.toString() ?? "",
        tekanan_diastolik: pemeriksaan?.tekanan_diastolik?.toString() ?? "",
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.put(`/petugas-ksr/pemeriksaan/${registration.id}`, {
            onSuccess: () => toast.success("Data pemeriksaan berhasil disimpan."),
        });
    };

    const height = Number(form.data.tinggi_badan);
    const weight = Number(form.data.berat_badan);
    const bmi = height > 0 && weight > 0 ? (weight / ((height / 100) ** 2)).toFixed(2) : "—";

    return (
        <>
            <Head title="Input Data Pemeriksaan" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/petugas-ksr/pemeriksaan" className="text-xl font-bold text-[#93000A]">SiPKM · Petugas KSR</Link>
                </header>
                <main className="mx-auto w-full max-w-[1000px] px-5 py-8 md:px-10">
                    <Link href="/petugas-ksr/pemeriksaan" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                        <ArrowLeft size={16} />Kembali ke daftar
                    </Link>
                    <h1 className="mt-3 text-2xl font-bold">Input Data Pemeriksaan</h1>
                    <p className="mt-1 text-sm text-slate-500">Catat hanya tinggi, berat, IMT, dan tekanan darah sesuai skema pemeriksaan.</p>

                    <section className="mt-6 rounded-xl border bg-white p-5">
                        <div className="grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <IdentityItem label="Nama mahasiswa" value={registration.nama} />
                            <IdentityItem label="No. register" value={registration.nomor_register} />
                            <IdentityItem label="Program studi" value={registration.program_studi} />
                        </div>
                        <div className="mt-4 border-t pt-4 text-sm">
                            <p className="font-semibold">{registration.metode_pemeriksaan === "klinik_unsur" ? "Klinik UNSUR" : "Klinik luar / mandiri"}</p>
                            {registration.jadwal && <p className="mt-1 text-slate-500">{registration.jadwal.tanggal} · {registration.jadwal.jam} · {registration.jadwal.lokasi}</p>}
                        </div>
                    </section>

                    <form onSubmit={submit} className="mt-5 rounded-xl border bg-white p-5">
                        <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
                            <label className="text-sm font-semibold">
                                Tanggal pemeriksaan
                                <input
                                    type="date"
                                    max={today}
                                    required
                                    value={form.data.tanggal_pemeriksaan}
                                    onChange={(event) => form.setData("tanggal_pemeriksaan", event.target.value)}
                                    className="mt-2 w-full rounded-lg border px-3 py-2.5 font-normal"
                                />
                                {form.errors.tanggal_pemeriksaan && <span className="mt-1 block text-xs font-normal text-red-600">{form.errors.tanggal_pemeriksaan}</span>}
                            </label>
                            <label className="text-sm font-semibold">
                                Tekanan sistolik (mmHg)
                                <input
                                    type="number"
                                    min="50"
                                    max="300"
                                    required
                                    value={form.data.tekanan_sistolik}
                                    onChange={(event) => form.setData("tekanan_sistolik", event.target.value)}
                                    className="mt-2 w-full rounded-lg border px-3 py-2.5 font-normal"
                                />
                                {form.errors.tekanan_sistolik && <span className="mt-1 block text-xs font-normal text-red-600">{form.errors.tekanan_sistolik}</span>}
                            </label>
                            <label className="text-sm font-semibold">
                                Tekanan diastolik (mmHg)
                                <input
                                    type="number"
                                    min="30"
                                    max="200"
                                    required
                                    value={form.data.tekanan_diastolik}
                                    onChange={(event) => form.setData("tekanan_diastolik", event.target.value)}
                                    className="mt-2 w-full rounded-lg border px-3 py-2.5 font-normal"
                                />
                                {form.errors.tekanan_diastolik && <span className="mt-1 block text-xs font-normal text-red-600">{form.errors.tekanan_diastolik}</span>}
                            </label>
                            <label className="text-sm font-semibold">
                                <span className="flex items-center gap-2"><Ruler size={16} />Tinggi badan (cm)</span>
                                <input
                                    type="number"
                                    min="0.01"
                                    max="999.99"
                                    step="0.01"
                                    required
                                    value={form.data.tinggi_badan}
                                    onChange={(event) => form.setData("tinggi_badan", event.target.value)}
                                    className="mt-2 w-full rounded-lg border px-3 py-2.5 font-normal"
                                />
                                {form.errors.tinggi_badan && <span className="mt-1 block text-xs font-normal text-red-600">{form.errors.tinggi_badan}</span>}
                            </label>
                            <label className="text-sm font-semibold">
                                <span className="flex items-center gap-2"><Weight size={16} />Berat badan (kg)</span>
                                <input
                                    type="number"
                                    min="0.01"
                                    max="999.99"
                                    step="0.01"
                                    required
                                    value={form.data.berat_badan}
                                    onChange={(event) => form.setData("berat_badan", event.target.value)}
                                    className="mt-2 w-full rounded-lg border px-3 py-2.5 font-normal"
                                />
                                {form.errors.berat_badan && <span className="mt-1 block text-xs font-normal text-red-600">{form.errors.berat_badan}</span>}
                            </label>
                        </div>

                        <div className="mt-5 rounded-lg bg-slate-50 p-4">
                            <p className="text-xs font-medium text-slate-500">IMT hasil perhitungan</p>
                            <p className="mt-1 text-lg font-bold">{bmi}</p>
                            <p className="mt-1 text-xs text-slate-500">Dihitung otomatis dari berat badan dan tinggi badan.</p>
                        </div>

                        <div className="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                            <Link href="/petugas-ksr/pemeriksaan" className="rounded-lg border px-4 py-2.5 text-center text-sm font-semibold text-slate-700">Batal</Link>
                            <button type="submit" disabled={form.processing} className="rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                                {form.processing ? "Menyimpan..." : "Simpan data pemeriksaan"}
                            </button>
                        </div>
                    </form>
                </main>
            </div>
        </>
    );
}

function IdentityItem({ label, value }: { label: string; value: string }) {
    return <div><p className="text-xs font-medium text-slate-500">{label}</p><p className="mt-1 text-sm font-semibold">{value}</p></div>;
}
