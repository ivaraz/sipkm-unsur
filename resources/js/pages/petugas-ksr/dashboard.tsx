import { Head, Link } from "@inertiajs/react";
import { ClipboardCheck, Clock3, Stethoscope, Users } from "lucide-react";

interface Props {
    summary: {
        total: number;
        terjadwal: number;
        belum_terjadwal: number;
        data_tercatat: number;
        belum_dicatat: number;
    };
    recent: Array<{
        id: number;
        nama: string;
        nomor_register: string;
        program_studi: string | null;
        status_pendaftaran: string;
        pemeriksaan_tercatat: boolean;
    }>;
}

export default function PetugasKsrDashboard({ summary, recent }: Props) {
    const cards = [
        ["Pendaftar", summary.total, Users],
        ["Terjadwal", summary.terjadwal, Clock3],
        ["Belum terjadwal", summary.belum_terjadwal, ClipboardCheck],
        ["Data tercatat", summary.data_tercatat, Stethoscope],
        ["Belum dicatat", summary.belum_dicatat, ClipboardCheck],
    ] as const;

    return (
        <>
            <Head title="Dashboard Petugas KSR" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/petugas-ksr/dashboard" className="text-xl font-bold text-[#93000A]">SiPKM · Petugas KSR</Link>
                </header>
                <main className="mx-auto w-full max-w-[1200px] px-5 py-8 md:px-10">
                    <h1 className="text-2xl font-bold">Dashboard Petugas KSR</h1>
                    <p className="mt-1 text-sm text-slate-500">Ringkasan pendaftar dan kelengkapan data pemeriksaan.</p>

                    <section className="mt-6 grid grid-cols-2 gap-3 md:grid-cols-5">
                        {cards.map(([label, value, Icon]) => (
                            <article key={label} className="rounded-xl border bg-white p-4">
                                <Icon size={18} className="text-[#B5000B]" />
                                <p className="mt-3 text-xs text-slate-500">{label}</p>
                                <p className="mt-1 text-2xl font-bold">{value}</p>
                            </article>
                        ))}
                    </section>

                    <section className="mt-5 overflow-hidden rounded-xl border bg-white">
                        <div className="flex items-center justify-between border-b px-5 py-4">
                            <h2 className="font-bold">Pendaftar terbaru</h2>
                            <Link href="/petugas-ksr/pemeriksaan" className="text-sm font-semibold text-[#B5000B]">Kelola pemeriksaan</Link>
                        </div>
                        {recent.length ? (
                            <div className="divide-y">
                                {recent.map((registration) => (
                                    <Link key={registration.id} href={`/petugas-ksr/pemeriksaan/${registration.id}`} className="grid grid-cols-1 gap-2 px-5 py-3 text-sm hover:bg-slate-50 sm:grid-cols-[1fr_180px]">
                                        <div>
                                            <p className="font-semibold">{registration.nama}</p>
                                            <p className="mt-1 text-xs text-slate-500">{registration.nomor_register} · {registration.program_studi ?? "-"}</p>
                                        </div>
                                        <div className="text-xs text-slate-500 sm:text-right">
                                            <p>{registration.status_pendaftaran}</p>
                                            <p className="mt-1">{registration.pemeriksaan_tercatat ? "Data tercatat" : "Belum dicatat"}</p>
                                        </div>
                                    </Link>
                                ))}
                            </div>
                        ) : (
                            <p className="p-5 text-sm text-slate-500">Belum ada pendaftar yang memenuhi syarat.</p>
                        )}
                    </section>
                </main>
            </div>
        </>
    );
}
