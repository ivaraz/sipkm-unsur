import { Head, Link } from "@inertiajs/react";
import { ClipboardCheck, Stethoscope } from "lucide-react";

interface Props {
    summary: {
        siap_tinjau: number;
        belum_dievaluasi: number;
        sudah_dievaluasi: number;
        hasil_spk_tersedia: number;
    };
    recent: Array<{
        id: number;
        nama: string;
        nomor_register: string;
        program_studi: string | null;
        tanggal_pemeriksaan: string;
        kategori_spk: string | null;
        sudah_dievaluasi: boolean;
    }>;
}

export default function DokterDashboard({ summary, recent }: Props) {
    return (
        <>
            <Head title="Dashboard Dokter" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/dokter/dashboard" className="text-xl font-bold text-[#93000A]">SiPKM · Dokter</Link>
                </header>
                <main className="mx-auto w-full max-w-[1200px] px-5 py-8 md:px-10">
                    <h1 className="text-2xl font-bold">Dashboard Dokter</h1>
                    <p className="mt-1 text-sm text-slate-500">Ringkasan pemeriksaan yang siap ditinjau dan dievaluasi.</p>

                    <section className="mt-6 grid grid-cols-2 gap-3 md:grid-cols-4">
                        {[
                            ["Siap ditinjau", summary.siap_tinjau],
                            ["Belum dievaluasi", summary.belum_dievaluasi],
                            ["Sudah dievaluasi", summary.sudah_dievaluasi],
                            ["Hasil SPK tersedia", summary.hasil_spk_tersedia],
                        ].map(([label, value]) => (
                            <article key={String(label)} className="rounded-xl border bg-white p-4">
                                <Stethoscope size={18} className="text-[#B5000B]" />
                                <p className="mt-3 text-xs text-slate-500">{String(label)}</p>
                                <p className="mt-1 text-2xl font-bold">{value}</p>
                            </article>
                        ))}
                    </section>

                    <section className="mt-5 overflow-hidden rounded-xl border bg-white">
                        <div className="flex items-center justify-between border-b px-5 py-4">
                            <h2 className="font-bold">Pemeriksaan terbaru</h2>
                            <Link href="/dokter/pemeriksaan" className="text-sm font-semibold text-[#B5000B]">Daftar pemeriksaan</Link>
                        </div>
                        {recent.length ? (
                            <div className="divide-y">
                                {recent.map((exam) => (
                                    <Link key={exam.id} href={`/dokter/pemeriksaan/${exam.id}`} className="grid grid-cols-1 gap-2 px-5 py-3 text-sm hover:bg-slate-50 sm:grid-cols-[1fr_180px]">
                                        <div>
                                            <p className="font-semibold">{exam.nama}</p>
                                            <p className="mt-1 text-xs text-slate-500">{exam.nomor_register} · {exam.program_studi ?? "-"}</p>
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
