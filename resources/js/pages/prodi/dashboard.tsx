import { Head, Link } from "@inertiajs/react";
import { GraduationCap, Users } from "lucide-react";

interface Props {
    study: { nama_prodi: string; jenjang: string; fakultas: string | null };
    summary: Record<string, number>;
    students: Array<{
        nama: string;
        nomor_register: string;
        periode: string | null;
        status_pembayaran: string;
        status_pendaftaran: string;
        srq20: string;
        evaluasi_dokter: string;
    }>;
}

export default function ProdiDashboard({ study, summary, students }: Props) {
    return (
        <>
            <Head title="Dashboard Program Studi" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/prodi/dashboard" className="text-xl font-bold text-[#93000A]">SiPKM · Program Studi</Link>
                </header>
                <main className="mx-auto w-full max-w-[1300px] px-5 py-8 md:px-10">
                    <div className="flex items-start gap-3">
                        <GraduationCap className="mt-1 text-[#B5000B]" size={24} />
                        <div>
                            <h1 className="text-2xl font-bold">{study.nama_prodi}</h1>
                            <p className="mt-1 text-sm text-slate-500">{study.fakultas ?? "-"} · Jenjang {study.jenjang}</p>
                        </div>
                    </div>

                    <section className="mt-6 grid grid-cols-2 gap-3 md:grid-cols-5">
                        {[
                            ["Mahasiswa", summary.total_mahasiswa],
                            ["Pembayaran valid", summary.pembayaran_tervalidasi],
                            ["Pendaftaran", summary.pendaftaran],
                            ["Pemeriksaan", summary.pemeriksaan],
                            ["Evaluasi dokter", summary.evaluasi_dokter],
                        ].map(([label, value]) => (
                            <article key={String(label)} className="rounded-xl border bg-white p-4">
                                <Users size={18} className="text-[#B5000B]" />
                                <p className="mt-3 text-xs text-slate-500">{label}</p>
                                <p className="mt-1 text-2xl font-bold">{value}</p>
                            </article>
                        ))}
                    </section>

                    <section className="mt-6 overflow-x-auto rounded-xl border bg-white">
                        <div className="p-5 pb-3"><h2 className="font-bold">Peserta dalam lingkup program studi</h2></div>
                        <table className="w-full min-w-[900px] text-left text-sm">
                            <thead className="border-y bg-slate-50 text-xs text-slate-500">
                                <tr><th className="p-3">Nama</th><th className="p-3">Nomor register</th><th className="p-3">Periode</th><th className="p-3">Pembayaran</th><th className="p-3">Pendaftaran</th><th className="p-3">SRQ-20</th><th className="p-3">Evaluasi</th></tr>
                            </thead>
                            <tbody>
                                {students.length ? students.map((student, index) => (
                                    <tr key={index} className="border-b last:border-0">
                                        <td className="p-3 font-medium">{student.nama}</td>
                                        <td className="p-3">{student.nomor_register}</td>
                                        <td className="p-3">{student.periode ?? "-"}</td>
                                        <td className="p-3">{student.status_pembayaran}</td>
                                        <td className="p-3">{student.status_pendaftaran}</td>
                                        <td className="p-3">{student.srq20}</td>
                                        <td className="p-3">{student.evaluasi_dokter}</td>
                                    </tr>
                                )) : (
                                    <tr><td colSpan={7} className="p-10 text-center text-slate-500">Belum ada peserta pada program studi ini.</td></tr>
                                )}
                            </tbody>
                        </table>
                    </section>
                </main>
            </div>
        </>
    );
}
