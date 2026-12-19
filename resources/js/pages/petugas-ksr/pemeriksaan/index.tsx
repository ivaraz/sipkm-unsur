import { Head, Link, router, useForm } from "@inertiajs/react";
import { Activity, Search } from "lucide-react";

type StatusPendaftaran = "menunggu" | "terjadwal" | "selesai";

interface Registration {
    id: number;
    nama: string;
    nomor_register: string;
    program_studi: string;
    metode_pemeriksaan: "klinik_unsur" | "klinik_luar";
    status_pendaftaran: StatusPendaftaran;
    tanggal_pendaftaran: string;
    jadwal: { tanggal: string; jam: string; lokasi: string } | null;
    pemeriksaan_tercatat: boolean;
    petugas: string | null;
}

interface Props {
    registrations: {
        data: Registration[];
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: { search: string; status: string };
}

const statusLabels: Record<StatusPendaftaran, string> = {
    menunggu: "Menunggu",
    terjadwal: "Terjadwal",
    selesai: "Selesai",
};

export default function PemeriksaanIndex({ registrations, filters }: Props) {
    const form = useForm({ search: filters.search, status: filters.status });

    const filter = (event: React.FormEvent) => {
        event.preventDefault();
        router.get("/petugas-ksr/pemeriksaan", form.data, { preserveState: true });
    };

    return (
        <>
            <Head title="Daftar Pemeriksaan - Petugas KSR" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/petugas-ksr/pemeriksaan" className="text-xl font-bold text-[#93000A]">SiPKM · Petugas KSR</Link>
                </header>
                <main className="mx-auto w-full max-w-[1300px] px-5 py-8 md:px-10">
                    <div className="flex items-start gap-3">
                        <Activity className="mt-1 text-[#B5000B]" size={24} />
                        <div>
                            <h1 className="text-2xl font-bold">Daftar Pemeriksaan</h1>
                            <p className="mt-1 text-sm text-slate-500">Pendaftar dengan pembayaran tervalidasi.</p>
                        </div>
                    </div>

                    <form onSubmit={filter} className="mt-6 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 sm:grid-cols-[1fr_180px_auto]">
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
                            value={form.data.status}
                            onChange={(event) => form.setData("status", event.target.value)}
                            className="rounded-lg border bg-white px-3 py-2.5 text-sm"
                        >
                            <option value="">Semua status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="terjadwal">Terjadwal</option>
                            <option value="selesai">Selesai</option>
                        </select>
                        <button type="submit" className="rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    </form>

                    <section className="mt-5 space-y-3">
                        {registrations.data.length ? registrations.data.map((registration) => (
                            <article key={registration.id} className="grid grid-cols-1 gap-4 rounded-xl border bg-white p-5 md:grid-cols-[1fr_1fr_auto] md:items-center">
                                <div>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <h2 className="font-bold">{registration.nama}</h2>
                                        <span className="rounded-full bg-slate-100 px-2.5 py-1 text-xs">{statusLabels[registration.status_pendaftaran]}</span>
                                    </div>
                                    <p className="mt-1 text-sm text-slate-500">{registration.nomor_register} · {registration.program_studi}</p>
                                </div>
                                <div className="text-sm">
                                    <p className="font-medium">{registration.metode_pemeriksaan === "klinik_unsur" ? "Klinik UNSUR" : "Klinik luar / mandiri"}</p>
                                    {registration.jadwal ? (
                                        <p className="mt-1 text-xs text-slate-500">{registration.jadwal.tanggal} · {registration.jadwal.jam} · {registration.jadwal.lokasi}</p>
                                    ) : (
                                        <p className="mt-1 text-xs text-slate-500">Tanggal daftar: {registration.tanggal_pendaftaran}</p>
                                    )}
                                    <p className="mt-1 text-xs text-slate-500">
                                        {registration.pemeriksaan_tercatat ? `Data dicatat${registration.petugas ? ` oleh ${registration.petugas}` : ""}` : "Data fisik belum dicatat"}
                                    </p>
                                </div>
                                <Link
                                    href={`/petugas-ksr/pemeriksaan/${registration.id}`}
                                    className="rounded-lg border border-[#B5000B] px-4 py-2.5 text-center text-sm font-semibold text-[#B5000B] hover:bg-red-50"
                                >
                                    {registration.pemeriksaan_tercatat ? "Lihat / perbarui data" : "Input data"}
                                </Link>
                            </article>
                        )) : (
                            <div className="rounded-xl border border-dashed bg-white p-10 text-center text-sm text-slate-500">Belum ada pendaftar yang memenuhi syarat pembayaran.</div>
                        )}
                    </section>

                    {registrations.links.length > 3 && (
                        <nav className="mt-5 flex flex-wrap gap-2">
                            {registrations.links.map((link, index) => (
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
