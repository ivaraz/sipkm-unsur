import { Head, Link, router, useForm } from "@inertiajs/react";
import { ClipboardCheck, Search } from "lucide-react";

interface Examination {
    id: number;
    tanggal_pemeriksaan: string;
    nama: string;
    nomor_register: string;
    program_studi: string;
    kategori_spk: string | null;
    rekomendasi_spk: "Sehat" | "Perlu Evaluasi Tindak Lanjut" | null;
    sudah_dievaluasi: boolean;
    tanggal_evaluasi: string | null;
}

interface Props {
    examinations: {
        data: Examination[];
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: { search: string; reviewed: string };
}

export default function DoctorExaminations({ examinations, filters }: Props) {
    const form = useForm({ search: filters.search, reviewed: filters.reviewed });

    const applyFilters = (event: React.FormEvent) => {
        event.preventDefault();
        router.get("/dokter/pemeriksaan", form.data, { preserveState: true });
    };

    return (
        <>
            <Head title="Pemeriksaan untuk Ditinjau" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/dokter/pemeriksaan" className="text-xl font-bold text-[#93000A]">SiPKM · Dokter</Link>
                </header>
                <main className="mx-auto w-full max-w-[1300px] px-5 py-8 md:px-10">
                    <div className="flex items-start gap-3">
                        <ClipboardCheck className="mt-1 text-[#B5000B]" size={24} />
                        <div>
                            <h1 className="text-2xl font-bold">Pemeriksaan untuk Ditinjau</h1>
                            <p className="mt-1 text-sm text-slate-500">Tinjau data pemeriksaan dan berikan evaluasi dokter.</p>
                        </div>
                    </div>

                    <form onSubmit={applyFilters} className="mt-6 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 sm:grid-cols-[1fr_180px_auto]">
                        <label className="relative">
                            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={17} />
                            <input
                                value={form.data.search}
                                onChange={(event) => form.setData("search", event.target.value)}
                                placeholder="Cari nama atau nomor register"
                                className="w-full rounded-lg border px-9 py-2.5 text-sm"
                            />
                        </label>
                        <select
                            value={form.data.reviewed}
                            onChange={(event) => form.setData("reviewed", event.target.value)}
                            className="rounded-lg border bg-white px-3 py-2.5 text-sm"
                        >
                            <option value="">Semua pemeriksaan</option>
                            <option value="no">Belum dievaluasi</option>
                            <option value="yes">Sudah dievaluasi</option>
                        </select>
                        <button type="submit" className="rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    </form>

                    <section className="mt-5 space-y-3">
                        {examinations.data.length ? examinations.data.map((examination) => (
                            <article key={examination.id} className="grid grid-cols-1 gap-4 rounded-xl border bg-white p-5 md:grid-cols-[1fr_1fr_auto] md:items-center">
                                <div>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <h2 className="font-bold">{examination.nama}</h2>
                                        <span className={`rounded-full px-2.5 py-1 text-xs font-semibold ${examination.sudah_dievaluasi ? "bg-emerald-50 text-emerald-700" : "bg-amber-50 text-amber-700"}`}>
                                            {examination.sudah_dievaluasi ? "Sudah dievaluasi" : "Perlu ditinjau"}
                                        </span>
                                    </div>
                                    <p className="mt-1 text-sm text-slate-500">{examination.nomor_register} · {examination.program_studi}</p>
                                </div>
                                <div className="text-sm">
                                    <p className="font-medium">Pemeriksaan {examination.tanggal_pemeriksaan}</p>
                                    <p className="mt-1 text-xs text-slate-500">
                                        Hasil SPK: {examination.rekomendasi_spk ? `${examination.rekomendasi_spk} (${examination.kategori_spk})` : "Belum tersedia"}
                                        {examination.tanggal_evaluasi ? ` · Evaluasi ${examination.tanggal_evaluasi}` : ""}
                                    </p>
                                </div>
                                <Link
                                    href={`/dokter/pemeriksaan/${examination.id}`}
                                    className="rounded-lg border border-[#B5000B] px-4 py-2.5 text-center text-sm font-semibold text-[#B5000B] hover:bg-red-50"
                                >
                                    {examination.sudah_dievaluasi ? "Lihat / perbarui" : "Tinjau hasil"}
                                </Link>
                            </article>
                        )) : (
                            <div className="rounded-xl border border-dashed bg-white p-10 text-center text-sm text-slate-500">Belum ada data pemeriksaan lengkap untuk ditinjau.</div>
                        )}
                    </section>

                    {examinations.links.length > 3 && (
                        <nav className="mt-5 flex flex-wrap gap-2">
                            {examinations.links.map((link, index) => (
                                <Link key={index} href={link.url ?? "#"} preserveScroll className={`rounded-lg border px-3 py-2 text-sm ${link.active ? "bg-[#B5000B] text-white" : "bg-white"}`}>
                                    <span dangerouslySetInnerHTML={{ __html: link.label }} />
                                </Link>
                            ))}
                        </nav>
                    )}
                </main>
            </div>
        </>
    );
}
