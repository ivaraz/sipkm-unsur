import { Head, Link } from "@inertiajs/react";
import { Building2, Users } from "lucide-react";

interface Props {
    faculty: { nama: string };
    summary: Record<string, number>;
    studies: Array<{
        id: number;
        nama_prodi: string;
        jenjang: string;
        total_mahasiswa: number;
        pembayaran_tervalidasi: number;
        pemeriksaan: number;
    }>;
}

export default function FakultasDashboard({ faculty, summary, studies }: Props) {
    return (
        <>
            <Head title="Dashboard Fakultas" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/fakultas/dashboard" className="text-xl font-bold text-[#93000A]">SiPKM · Fakultas</Link>
                </header>
                <main className="mx-auto w-full max-w-[1200px] px-5 py-8 md:px-10">
                    <div className="flex items-start gap-3">
                        <Building2 className="mt-1 text-[#B5000B]" size={24} />
                        <div>
                            <h1 className="text-2xl font-bold">{faculty.nama}</h1>
                            <p className="mt-1 text-sm text-slate-500">Ringkasan pemeriksaan kesehatan dalam lingkup fakultas.</p>
                        </div>
                    </div>

                    <section className="mt-6 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
                        {[
                            ["Program studi", summary.jumlah_prodi],
                            ["Mahasiswa", summary.total_mahasiswa],
                            ["Pembayaran valid", summary.pembayaran_tervalidasi],
                            ["Pendaftaran", summary.pendaftaran],
                            ["Pemeriksaan", summary.pemeriksaan],
                            ["Evaluasi dokter", summary.evaluasi_dokter],
                        ].map(([label, value]) => (
                            <article key={String(label)} className="rounded-xl border bg-white p-4">
                                <Users size={18} className="text-[#B5000B]" />
                                <p className="mt-3 text-xs text-slate-500">{label}</p>
                                <p className="mt-1 text-2xl font-bold">{String(value)}</p>
                            </article>
                        ))}
                    </section>

                    <section className="mt-6 rounded-xl border bg-white p-5">
                        <h2 className="font-bold">Ringkasan per program studi</h2>
                        {studies.length ? (
                            <div className="mt-4 grid grid-cols-1 gap-3 md:grid-cols-2">
                                {studies.map((study) => (
                                    <article key={study.id} className="rounded-xl border p-4">
                                        <p className="font-semibold">{study.nama_prodi}</p>
                                        <p className="mt-1 text-xs text-slate-500">Jenjang {study.jenjang}</p>
                                        <dl className="mt-3 grid grid-cols-3 gap-2 text-sm">
                                            <div><dt className="text-xs text-slate-500">Mahasiswa</dt><dd className="font-bold">{study.total_mahasiswa}</dd></div>
                                            <div><dt className="text-xs text-slate-500">Pembayaran valid</dt><dd className="font-bold">{study.pembayaran_tervalidasi}</dd></div>
                                            <div><dt className="text-xs text-slate-500">Pemeriksaan</dt><dd className="font-bold">{study.pemeriksaan}</dd></div>
                                        </dl>
                                    </article>
                                ))}
                            </div>
                        ) : (
                            <p className="mt-3 text-sm text-slate-500">Belum ada program studi dalam lingkup fakultas.</p>
                        )}
                    </section>
                </main>
            </div>
        </>
    );
}
