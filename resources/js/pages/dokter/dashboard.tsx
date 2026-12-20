import { Head, Link } from "@inertiajs/react";
import { Stethoscope } from "lucide-react";

interface DashboardExamination {
    id: number;
    nama: string;
    nomor_register: string;
    program_studi: string | null;
    tanggal_pemeriksaan: string;
    kategori_spk: string | null;
    rekomendasi_spk: "Sehat" | "Perlu Evaluasi Tindak Lanjut" | null;
    nilai_defuzzifikasi: string | null;
    sudah_dievaluasi: boolean;
}

interface Props {
    summary: {
        siap_tinjau: number;
        belum_dievaluasi: number;
        sudah_dievaluasi: number;
        hasil_spk_tersedia: number;
        sehat: number;
        perlu_evaluasi_tindak_lanjut: number;
    };
    spkCategories: {
        sehat: DashboardExamination[];
        perlu_evaluasi_tindak_lanjut: DashboardExamination[];
    };
    recent: DashboardExamination[];
}

export default function DokterDashboard({ summary, spkCategories, recent }: Props) {
    return (
        <>
            <Head title="Dashboard Dokter" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/dokter/dashboard" className="text-xl font-bold text-[#93000A]">SiPKM · Dokter</Link>
                </header>
                <main className="mx-auto w-full max-w-[1200px] px-5 py-8 md:px-10">
                    <h1 className="text-2xl font-bold">Dashboard Dokter</h1>
                    <p className="mt-1 text-sm text-slate-500">Ringkasan pemeriksaan dan rekomendasi kategori berdasarkan hasil SPK.</p>

                    <section className="mt-6 grid grid-cols-2 gap-3 md:grid-cols-3 lg:grid-cols-6">
                        {[
                            ["Siap ditinjau", summary.siap_tinjau],
                            ["Belum dievaluasi", summary.belum_dievaluasi],
                            ["Sudah dievaluasi", summary.sudah_dievaluasi],
                            ["Hasil SPK tersedia", summary.hasil_spk_tersedia],
                            ["Sehat (SPK)", summary.sehat],
                            ["Perlu Evaluasi Tindak Lanjut (SPK)", summary.perlu_evaluasi_tindak_lanjut],
                        ].map(([label, value]) => (
                            <article key={String(label)} className="rounded-xl border bg-white p-4">
                                <Stethoscope size={18} className="text-[#B5000B]" />
                                <p className="mt-3 text-xs text-slate-500">{String(label)}</p>
                                <p className="mt-1 text-2xl font-bold">{value}</p>
                            </article>
                        ))}
                    </section>

                    <section className="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-2">
                        <CategoryPanel
                            title="Sehat"
                            subtitle="Rekomendasi hasil SPK: kondisi normal"
                            badgeClass="bg-emerald-50 text-emerald-700"
                            items={spkCategories.sehat}
                            emptyText="Belum ada mahasiswa dengan rekomendasi SPK Sehat."
                        />
                        <CategoryPanel
                            title="Perlu Evaluasi Tindak Lanjut"
                            subtitle="Rekomendasi hasil SPK: perlu perhatian / evaluasi lanjut"
                            badgeClass="bg-rose-50 text-rose-700"
                            items={spkCategories.perlu_evaluasi_tindak_lanjut}
                            emptyText="Belum ada mahasiswa dengan rekomendasi SPK Perlu Evaluasi Tindak Lanjut."
                        />
                    </section>

                    <section className="mt-5 overflow-hidden rounded-xl border bg-white">
                        <div className="flex items-center justify-between border-b px-5 py-4">
                            <h2 className="font-bold">Pemeriksaan terbaru</h2>
                            <Link href="/dokter/pemeriksaan" className="text-sm font-semibold text-[#B5000B]">Daftar pemeriksaan</Link>
                        </div>
                        {recent.length ? (
                            <div className="divide-y">
                                {recent.map((exam) => (
                                    <Link key={exam.id} href={`/dokter/pemeriksaan/${exam.id}`} className="grid grid-cols-1 gap-2 px-5 py-3 text-sm hover:bg-slate-50 sm:grid-cols-[1fr_auto_180px] sm:items-center">
                                        <div>
                                            <p className="font-semibold">{exam.nama}</p>
                                            <p className="mt-1 text-xs text-slate-500">{exam.nomor_register} · {exam.program_studi ?? "-"}</p>
                                        </div>
                                        <div>
                                            <SpkBadge rekomendasi={exam.rekomendasi_spk} />
                                        </div>
                                        <div className="text-xs text-slate-500 sm:text-right">
                                            <p>{exam.sudah_dievaluasi ? "Sudah dievaluasi" : "Belum dievaluasi"}</p>
                                            <p className="mt-1">{exam.tanggal_pemeriksaan}</p>
                                        </div>
                                    </Link>
                                ))}
                            </div>
                        ) : (
                            <p className="p-5 text-sm text-slate-500">Belum ada pemeriksaan lengkap untuk ditinjau.</p>
                        )}
                    </section>
                </main>
            </div>
        </>
    );
}

function CategoryPanel({
    title,
    subtitle,
    badgeClass,
    items,
    emptyText,
}: {
    title: string;
    subtitle: string;
    badgeClass: string;
    items: DashboardExamination[];
    emptyText: string;
}) {
    return (
        <section className="overflow-hidden rounded-xl border bg-white">
            <div className="flex items-center justify-between border-b px-5 py-4">
                <div>
                    <h2 className="font-bold">{title}</h2>
                    <p className="mt-0.5 text-xs text-slate-500">{subtitle}</p>
                </div>
                <span className={`rounded-full px-3 py-1 text-xs font-semibold ${badgeClass}`}>
                    {items.length} mahasiswa
                </span>
            </div>
            {items.length ? (
                <div className="divide-y">
                    {items.map((exam) => (
                        <Link key={exam.id} href={`/dokter/pemeriksaan/${exam.id}`} className="flex items-center justify-between gap-3 px-5 py-3 text-sm hover:bg-slate-50">
                            <div>
                                <p className="font-semibold">{exam.nama}</p>
                                <p className="mt-1 text-xs text-slate-500">
                                    {exam.nomor_register} · {exam.program_studi ?? "-"}
                                </p>
                                <p className="mt-1 text-xs text-slate-500">
                                    SPK: {exam.kategori_spk ?? "-"}{exam.nilai_defuzzifikasi ? ` (${exam.nilai_defuzzifikasi})` : ""}
                                </p>
                            </div>
                            <div className="text-right text-xs text-slate-500">
                                <p>{exam.sudah_dievaluasi ? "Sudah dievaluasi" : "Belum dievaluasi"}</p>
                                <p className="mt-1">{exam.tanggal_pemeriksaan}</p>
                            </div>
                        </Link>
                    ))}
                </div>
            ) : (
                <p className="p-5 text-sm text-slate-500">{emptyText}</p>
            )}
        </section>
    );
}

function SpkBadge({ rekomendasi }: { rekomendasi: DashboardExamination["rekomendasi_spk"] }) {
    if (!rekomendasi) {
        return <span className="inline-flex rounded-full bg-slate-100 px-2.5 py-1 text-xs font-medium text-slate-600">SPK belum tersedia</span>;
    }

    return (
        <span
            className={`inline-flex rounded-full px-2.5 py-1 text-xs font-semibold ${
                rekomendasi === "Sehat"
                    ? "bg-emerald-50 text-emerald-700"
                    : "bg-rose-50 text-rose-700"
            }`}
        >
            {rekomendasi}
        </span>
    );
}
