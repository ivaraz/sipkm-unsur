import { Head, Link, useForm } from "@inertiajs/react";
import { ArrowLeft, ClipboardCheck, Stethoscope } from "lucide-react";
import { useState } from "react";
import { toast } from "sonner";
import { SRQ20_QUESTIONS } from "@/lib/srq20-questions";

interface Props {
    examination: {
        id: number;
        tanggal_pemeriksaan: string;
        tinggi_badan: string;
        berat_badan: string;
        imt: string;
        tekanan_darah: string;
        metode_pemeriksaan: "klinik_unsur" | "klinik_luar";
        mahasiswa: {
            nama: string;
            nomor_register: string;
            program_studi: string;
        };
        hasil_spk: {
            nilai_defuzzifikasi: string;
            kategori_kondisi: string;
            rekomendasi_spk: "Sehat" | "Perlu Evaluasi Tindak Lanjut" | null;
            tanggal_analisis: string;
            versi_metode: string;
        } | null;
        srq20: {
            tanggal_pengisian: string;
            total_skor: number;
            status_screening: "terindikasi" | "tidak_terindikasi";
            jawaban: Array<{
                no_pertanyaan: number;
                jawaban: "ya" | "tidak";
                skor: number;
            }>;
        } | null;
        evaluasi: {
            kesimpulan: string;
            catatan: string | null;
            rekomendasi_tindak_lanjut: string | null;
        } | null;
    };
}

export default function DoctorExaminationShow({ examination }: Props) {
    const { mahasiswa, hasil_spk, srq20, evaluasi } = examination;
    const [showSrq20Answers, setShowSrq20Answers] = useState(false);
    const form = useForm({
        kesimpulan: evaluasi?.kesimpulan ?? "",
        catatan: evaluasi?.catatan ?? "",
        rekomendasi_tindak_lanjut: evaluasi?.rekomendasi_tindak_lanjut ?? "",
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.put(`/dokter/pemeriksaan/${examination.id}/evaluasi`, {
            onSuccess: () => toast.success("Evaluasi dokter berhasil disimpan."),
        });
    };

    return (
        <>
            <Head title="Detail Pemeriksaan dan Evaluasi Dokter" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/dokter/pemeriksaan" className="text-xl font-bold text-[#93000A]">SiPKM · Dokter</Link>
                </header>
                <main className="mx-auto w-full max-w-[1100px] px-5 py-8 md:px-10">
                    <Link href="/dokter/pemeriksaan" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                        <ArrowLeft size={16} />Kembali ke daftar
                    </Link>
                    <h1 className="mt-3 text-2xl font-bold">Detail Pemeriksaan</h1>

                    <section className="mt-5 rounded-xl border bg-white p-5">
                        <h2 className="font-bold">Identitas mahasiswa</h2>
                        <div className="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                            <IdentityItem label="Nama" value={mahasiswa.nama} />
                            <IdentityItem label="No. register" value={mahasiswa.nomor_register} />
                            <IdentityItem label="Program studi" value={mahasiswa.program_studi} />
                        </div>
                        <p className="mt-4 border-t pt-4 text-sm text-slate-600">
                            {examination.metode_pemeriksaan === "klinik_unsur" ? "Klinik UNSUR" : "Klinik luar / mandiri"} · {examination.tanggal_pemeriksaan}
                        </p>
                    </section>

                    <section className="mt-5 rounded-xl border bg-white p-5">
                        <h2 className="flex items-center gap-2 font-bold"><Stethoscope size={19} className="text-[#B5000B]" />Data pemeriksaan fisik</h2>
                        <dl className="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-4">
                            <DataItem label="Tinggi badan" value={`${examination.tinggi_badan} cm`} />
                            <DataItem label="Berat badan" value={`${examination.berat_badan} kg`} />
                            <DataItem label="IMT" value={examination.imt} />
                            <DataItem label="Tekanan darah" value={examination.tekanan_darah} />
                        </dl>
                    </section>

                    <section className="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">
                        <article className="rounded-xl border bg-white p-5">
                            <h2 className="font-bold">Hasil SPK</h2>
                            {hasil_spk ? (
                                <>
                                    <p className="mt-3 text-sm"><strong>Rekomendasi SPK:</strong> {hasil_spk.rekomendasi_spk ?? "-"}</p>
                                    <p className="mt-1 text-sm"><strong>Kategori:</strong> {hasil_spk.kategori_kondisi}</p>
                                    <p className="mt-1 text-sm"><strong>Nilai defuzzifikasi:</strong> {hasil_spk.nilai_defuzzifikasi}</p>
                                    <p className="mt-1 text-xs text-slate-500">{hasil_spk.versi_metode} · {hasil_spk.tanggal_analisis}</p>
                                </>
                            ) : <p className="mt-3 text-sm text-slate-500">Hasil SPK belum tersedia.</p>}
                            <p className="mt-3 text-xs text-slate-500">Hasil pengolahan sistem, bukan pengganti evaluasi atau diagnosis dokter.</p>
                        </article>
                        <article className="rounded-xl border bg-white p-5">
                            <h2 className="font-bold">Skrining SRQ-20</h2>
                            {srq20 ? (
                                <>
                                    <p className="mt-3 text-sm"><strong>Skor:</strong> {srq20.total_skor}</p>
                                    <p className="mt-1 text-sm"><strong>Status skrining:</strong> {srq20.status_screening === "terindikasi" ? "Terindikasi" : "Tidak terindikasi"}</p>
                                    <p className="mt-1 text-xs text-slate-500">Diisi {srq20.tanggal_pengisian}</p>
                                </>
                            ) : <p className="mt-3 text-sm text-slate-500">SRQ-20 belum diisi.</p>}
                            <p className="mt-3 text-xs text-slate-500">Instrumen skrining, bukan diagnosis medis.</p>
                            {srq20 && srq20.jawaban.length > 0 && (
                                <button
                                    type="button"
                                    onClick={() => setShowSrq20Answers((open) => !open)}
                                    className="mt-3 text-xs font-semibold text-[#B5000B] hover:underline"
                                >
                                    {showSrq20Answers ? "Sembunyikan detail jawaban SRQ-20" : `Lihat detail jawaban SRQ-20 (${srq20.jawaban.length})`}
                                </button>
                            )}
                        </article>
                    </section>

                    {srq20 && showSrq20Answers && srq20.jawaban.length > 0 && (
                        <section className="mt-5 rounded-xl border bg-white p-5">
                            <div className="flex flex-wrap items-center justify-between gap-2">
                                <h2 className="font-bold">Detail Jawaban Tes SRQ-20</h2>
                                <span className="text-xs text-slate-500">
                                    Total skor: {srq20.total_skor} / {srq20.jawaban.length}
                                </span>
                            </div>
                            <div className="mt-4 divide-y rounded-lg border">
                                {srq20.jawaban.map((item) => {
                                    const questionText = SRQ20_QUESTIONS[item.no_pertanyaan - 1] ?? `Pertanyaan ${item.no_pertanyaan}`;
                                    const isYes = item.jawaban === "ya";

                                    return (
                                        <div key={item.no_pertanyaan} className="flex items-center justify-between gap-4 px-4 py-2.5 text-sm">
                                            <p>
                                                <span className="mr-2 font-semibold text-slate-500">{item.no_pertanyaan}.</span>
                                                {questionText}
                                            </p>
                                            <span
                                                className={`shrink-0 rounded-full px-2.5 py-0.5 text-xs font-semibold ${
                                                    isYes ? "bg-rose-50 text-rose-700" : "bg-slate-100 text-slate-600"
                                                }`}
                                            >
                                                {isYes ? "Ya" : "Tidak"}
                                            </span>
                                        </div>
                                    );
                                })}
                            </div>
                        </section>
                    )}

                    <form onSubmit={submit} className="mt-5 rounded-xl border bg-white p-5">
                        <h2 className="flex items-center gap-2 text-lg font-bold"><ClipboardCheck size={20} className="text-[#B5000B]" />Evaluasi dokter</h2>
                        <div className="mt-4 space-y-4">
                            <label className="block text-sm font-semibold">
                                Kesimpulan
                                <select
                                    required
                                    value={form.data.kesimpulan}
                                    onChange={(event) => {
                                        const value = event.target.value;
                                        form.setData((previous) => ({
                                            ...previous,
                                            kesimpulan: value,
                                            rekomendasi_tindak_lanjut:
                                                value === "Tidak Sehat" ? previous.rekomendasi_tindak_lanjut : "",
                                        }));
                                    }}
                                    className="mt-2 w-full rounded-lg border bg-white px-3 py-2.5 font-normal"
                                >
                                    <option value="">Pilih kesimpulan</option>
                                    <option value="Sehat">Sehat</option>
                                    <option value="Tidak Sehat">Tidak Sehat</option>
                                </select>
                                {form.errors.kesimpulan && <span className="mt-1 block text-xs font-normal text-red-600">{form.errors.kesimpulan}</span>}
                            </label>
                            <label className="block text-sm font-semibold">
                                Catatan
                                <textarea
                                    rows={4}
                                    value={form.data.catatan}
                                    onChange={(event) => form.setData("catatan", event.target.value)}
                                    className="mt-2 w-full rounded-lg border px-3 py-2.5 font-normal"
                                />
                                {form.errors.catatan && <span className="mt-1 block text-xs font-normal text-red-600">{form.errors.catatan}</span>}
                            </label>
                            {form.data.kesimpulan === "Tidak Sehat" && (
                                <label className="block text-sm font-semibold">
                                    Rekomendasi tindak lanjut
                                    <textarea
                                        rows={4}
                                        required
                                        value={form.data.rekomendasi_tindak_lanjut}
                                        onChange={(event) => form.setData("rekomendasi_tindak_lanjut", event.target.value)}
                                        className="mt-2 w-full rounded-lg border px-3 py-2.5 font-normal"
                                    />
                                    {form.errors.rekomendasi_tindak_lanjut && <span className="mt-1 block text-xs font-normal text-red-600">{form.errors.rekomendasi_tindak_lanjut}</span>}
                                </label>
                            )}
                        </div>
                        <div className="mt-5 flex justify-end">
                            <button type="submit" disabled={form.processing} className="rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                                {form.processing ? "Menyimpan..." : evaluasi ? "Perbarui evaluasi" : "Simpan evaluasi"}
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

function DataItem({ label, value }: { label: string; value: string }) {
    return <div><dt className="text-xs font-medium text-slate-500">{label}</dt><dd className="mt-1 text-sm font-semibold">{value}</dd></div>;
}
