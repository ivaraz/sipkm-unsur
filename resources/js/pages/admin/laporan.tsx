import { Head, Link, router, useForm } from "@inertiajs/react";
import { Download, FileText, Filter } from "lucide-react";

interface Props {
    summary: Record<string, number>;
    records: Array<Record<string, string>>;
    reports: { data: Array<{ id: number; jenis_laporan: string; tanggal_mulai: string; tanggal_selesai: string; tanggal_dibuat: string; file_laporan: string | null; dibuat_oleh: string | null }>; links: any[] };
    filters: Record<string, string>;
    periods: Array<{ id_periode: number; nama_periode: string; tahun: number }>;
    faculties: Array<{ id_fakultas: number; nama_fakultas: string }>;
    programStudies: Array<{ id_prodi: number; nama_prodi: string }>;
}

export default function Laporan({ summary, records, reports, filters, periods, faculties, programStudies }: Props) {
    const filter = useForm({
        tanggal_mulai: filters.tanggal_mulai ?? "",
        tanggal_selesai: filters.tanggal_selesai ?? "",
        jenis_laporan: filters.jenis_laporan ?? "",
        id_periode: filters.id_periode ?? "",
        id_fakultas: filters.id_fakultas ?? "",
        id_prodi: filters.id_prodi ?? "",
    });

    const applyFilters = (event: React.FormEvent) => {
        event.preventDefault();
        router.get("/admin/laporan", filter.data, { preserveState: true });
    };

    const createReport = (event: React.FormEvent) => {
        event.preventDefault();
        filter.post("/admin/laporan");
    };

    return (
        <>
            <Head title="Laporan Pemeriksaan" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10"><Link href="/admin/laporan" className="text-xl font-bold text-[#93000A]">SiPKM Admin</Link></header>
                <main className="mx-auto w-full max-w-[1400px] px-5 py-8 md:px-10">
                    <h1 className="text-2xl font-bold">Laporan dan Filter Laporan</h1>
                    <p className="mt-1 text-sm text-slate-500">Ringkasan dari data transaksi dan pemeriksaan yang tersimpan.</p>

                    <form onSubmit={applyFilters} className="mt-6 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 md:grid-cols-3 xl:grid-cols-6">
                        <label className="text-xs font-medium">Mulai<input type="date" value={filter.data.tanggal_mulai} onChange={(e) => filter.setData("tanggal_mulai", e.target.value)} className="mt-1 w-full rounded-lg border px-3 py-2 text-sm" /></label>
                        <label className="text-xs font-medium">Selesai<input type="date" value={filter.data.tanggal_selesai} onChange={(e) => filter.setData("tanggal_selesai", e.target.value)} className="mt-1 w-full rounded-lg border px-3 py-2 text-sm" /></label>
                        <label className="text-xs font-medium">Jenis<select value={filter.data.jenis_laporan} onChange={(e) => filter.setData("jenis_laporan", e.target.value)} className="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option value="">Pilih jenis</option><option value="keseluruhan">Keseluruhan</option><option value="periode_pmb">Periode PMB</option><option value="fakultas">Fakultas</option><option value="program_studi">Program Studi</option></select></label>
                        <label className="text-xs font-medium">Periode<select value={filter.data.id_periode} onChange={(e) => filter.setData("id_periode", e.target.value)} className="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option value="">Semua</option>{periods.map((p) => <option key={p.id_periode} value={p.id_periode}>{p.nama_periode} {p.tahun}</option>)}</select></label>
                        <label className="text-xs font-medium">Fakultas<select value={filter.data.id_fakultas} onChange={(e) => filter.setData("id_fakultas", e.target.value)} className="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option value="">Semua</option>{faculties.map((f) => <option key={f.id_fakultas} value={f.id_fakultas}>{f.nama_fakultas}</option>)}</select></label>
                        <label className="text-xs font-medium">Program Studi<select value={filter.data.id_prodi} onChange={(e) => filter.setData("id_prodi", e.target.value)} className="mt-1 w-full rounded-lg border px-3 py-2 text-sm"><option value="">Semua</option>{programStudies.map((p) => <option key={p.id_prodi} value={p.id_prodi}>{p.nama_prodi}</option>)}</select></label>
                        <button type="submit" className="flex items-center justify-center gap-2 rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white md:col-span-3 xl:col-span-6"><Filter size={16} />Terapkan filter</button>
                    </form>

                    <section className="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4 xl:grid-cols-7">
                        {[
                            ["Peserta", summary.peserta],
                            ["Pendaftaran", summary.pendaftaran],
                            ["Pembayaran menunggu", summary.pembayaran_menunggu],
                            ["Pembayaran valid", summary.pembayaran_tervalidasi],
                            ["Pemeriksaan", summary.pemeriksaan],
                            ["Evaluasi dokter", summary.evaluasi_dokter],
                            ["Pembayaran ditolak", summary.pembayaran_ditolak],
                        ].map(([label, value]) => <article key={String(label)} className="rounded-xl border bg-white p-4"><p className="text-xs text-slate-500">{label}</p><p className="mt-1 text-2xl font-bold">{value}</p></article>)}
                    </section>

                    <div className="mt-5 overflow-x-auto rounded-xl border bg-white">
                        <table className="w-full min-w-[1000px] text-left text-sm">
                            <thead className="border-b bg-slate-50 text-xs text-slate-500"><tr><th className="p-3">Peserta</th><th className="p-3">Nomor register</th><th className="p-3">Prodi</th><th className="p-3">Fakultas</th><th className="p-3">Periode</th><th className="p-3">Pembayaran</th><th className="p-3">Pendaftaran</th><th className="p-3">SRQ-20</th><th className="p-3">SPK</th><th className="p-3">Evaluasi</th></tr></thead>
                            <tbody>{records.length ? records.map((record, index) => <tr key={index} className="border-b last:border-0"><td className="p-3 font-medium">{record.nama}</td><td className="p-3">{record.nomor_register}</td><td className="p-3">{record.program_studi}</td><td className="p-3">{record.fakultas}</td><td className="p-3">{record.periode}</td><td className="p-3">{record.status_pembayaran}</td><td className="p-3">{record.status_pendaftaran}</td><td className="p-3">{record.status_srq20}</td><td className="p-3">{record.hasil_spk}</td><td className="p-3">{record.evaluasi_dokter}</td></tr>) : <tr><td colSpan={10} className="p-10 text-center text-slate-500">Tidak ada data pada filter ini.</td></tr>}</tbody>
                        </table>
                    </div>

                    <form onSubmit={createReport} className="mt-5 flex flex-col items-start justify-between gap-3 rounded-xl border bg-white p-4 sm:flex-row sm:items-center">
                        <div><h2 className="font-bold">Simpan laporan CSV</h2><p className="mt-1 text-xs text-slate-500">Filter saat ini akan disimpan sebagai laporan transaksi.</p></div>
                        <button type="submit" disabled={filter.processing || !filter.data.jenis_laporan} className="inline-flex items-center gap-2 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60"><FileText size={16} />Buat laporan</button>
                    </form>

                    <section className="mt-5 rounded-xl border bg-white p-5">
                        <h2 className="font-bold">Riwayat laporan</h2>
                        {reports.data.length ? <div className="mt-3 divide-y">{reports.data.map((report) => <div key={report.id} className="flex flex-col justify-between gap-3 py-3 sm:flex-row sm:items-center"><div><p className="text-sm font-semibold">{report.jenis_laporan.replaceAll("_", " ")}</p><p className="mt-1 text-xs text-slate-500">{report.tanggal_mulai} – {report.tanggal_selesai} · dibuat {report.tanggal_dibuat}{report.dibuat_oleh ? ` oleh ${report.dibuat_oleh}` : ""}</p></div>{report.file_laporan ? <a href={`/admin/laporan/${report.id}/download`} className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]"><Download size={16} />Unduh CSV</a> : <span className="text-xs text-slate-400">File laporan belum tersedia</span>}</div>)}</div> : <p className="mt-3 text-sm text-slate-500">Belum ada laporan tersimpan.</p>}
                    </section>
                </main>
            </div>
        </>
    );
}
