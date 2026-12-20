import { Head, Link, router, useForm } from '@inertiajs/react';
import { Download, Filter } from 'lucide-react';

type ReportRecord = {
    nomor_register: string;
    nama: string;
    program_studi: string;
    fakultas: string;
    periode: string;
    status_pembayaran: string;
    status_pendaftaran: string;
    status_srq20: string;
    hasil_spk: string;
    evaluasi_dokter: string;
};

type ReportFilters = {
    tanggal_mulai: string;
    tanggal_selesai: string;
    id_periode: string;
};

type ReportProps = {
    scope: 'fakultas' | 'prodi';
    unit: string;
    summary: Record<string, number>;
    records: {
        data: ReportRecord[];
        links: Array<{ url: string | null; label: string; active: boolean }>;
    };
    filters: ReportFilters;
    periods: Array<{ id_periode: number; nama_periode: string; tahun: number }>;
};

const summaryLabels: Record<string, string> = {
    peserta: 'Peserta',
    pendaftaran: 'Pendaftaran',
    pembayaran_menunggu: 'Pembayaran menunggu',
    pembayaran_tervalidasi: 'Pembayaran tervalidasi',
    pembayaran_ditolak: 'Pembayaran ditolak',
    pemeriksaan: 'Pemeriksaan',
    evaluasi_dokter: 'Evaluasi dokter',
};

export default function ScopedUnitReport({
    scope,
    unit,
    summary,
    records,
    filters,
    periods,
}: ReportProps) {
    const form = useForm(filters);
    const basePath = `/${scope}/laporan`;
    const exportQuery = new URLSearchParams(form.data).toString();

    function applyFilters(event: React.FormEvent<HTMLFormElement>) {
        event.preventDefault();
        router.get(basePath, form.data, {
            preserveState: true,
            preserveScroll: true,
        });
    }

    return (
        <>
            <Head title={`Laporan ${scope === 'prodi' ? 'Program Studi' : 'Fakultas'}`} />
            <main className="mx-auto w-full max-w-[1400px] px-5 py-8 md:px-10">
                <header className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                    <div>
                        <p className="text-sm font-semibold text-[#93000A]">
                            Laporan {scope === 'prodi' ? 'Program Studi' : 'Fakultas'}
                        </p>
                        <h1 className="mt-1 text-2xl font-bold text-slate-900">{unit}</h1>
                        <p className="mt-1 text-sm text-slate-500">
                            Ringkasan peserta dan proses pemeriksaan dalam lingkup akses Anda.
                        </p>
                    </div>
                    <a
                        href={`${basePath}/export?${exportQuery}`}
                        className="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#93000A]"
                    >
                        <Download size={16} />
                        Unduh CSV
                    </a>
                </header>

                <form
                    onSubmit={applyFilters}
                    className="mt-6 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 sm:grid-cols-2 lg:grid-cols-4"
                >
                    <label className="text-xs font-medium text-slate-700">
                        Tanggal pendaftaran mulai
                        <input
                            type="date"
                            value={form.data.tanggal_mulai}
                            onChange={(event) => form.setData('tanggal_mulai', event.target.value)}
                            className="mt-1 w-full rounded-lg border px-3 py-2 text-sm"
                        />
                    </label>
                    <label className="text-xs font-medium text-slate-700">
                        Tanggal pendaftaran selesai
                        <input
                            type="date"
                            value={form.data.tanggal_selesai}
                            onChange={(event) => form.setData('tanggal_selesai', event.target.value)}
                            className="mt-1 w-full rounded-lg border px-3 py-2 text-sm"
                        />
                    </label>
                    <label className="text-xs font-medium text-slate-700">
                        Periode PMB
                        <select
                            value={form.data.id_periode}
                            onChange={(event) => form.setData('id_periode', event.target.value)}
                            className="mt-1 w-full rounded-lg border bg-white px-3 py-2 text-sm"
                        >
                            <option value="">Semua periode</option>
                            {periods.map((period) => (
                                <option key={period.id_periode} value={period.id_periode}>
                                    {period.nama_periode} {period.tahun}
                                </option>
                            ))}
                        </select>
                    </label>
                    <div className="flex items-end">
                        <button
                            type="submit"
                            disabled={form.processing}
                            className="inline-flex w-full items-center justify-center gap-2 rounded-lg border px-4 py-2 text-sm font-semibold text-[#93000A] hover:bg-[#FCF3F2] disabled:opacity-60"
                        >
                            <Filter size={16} />
                            Terapkan filter
                        </button>
                    </div>
                    {Object.values(form.errors).length > 0 && (
                        <p className="text-sm text-red-700 sm:col-span-2 lg:col-span-4">
                            Periksa kembali rentang tanggal dan periode yang dipilih.
                        </p>
                    )}
                </form>

                <section className="mt-5 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-7">
                    {Object.entries(summaryLabels).map(([key, label]) => (
                        <article key={key} className="rounded-xl border bg-white p-4">
                            <p className="text-xs text-slate-500">{label}</p>
                            <p className="mt-1 text-2xl font-bold text-slate-900">
                                {summary[key] ?? 0}
                            </p>
                        </article>
                    ))}
                </section>

                <section className="mt-5 overflow-x-auto rounded-xl border bg-white">
                    <div className="border-b p-5">
                        <h2 className="font-bold text-slate-900">Data peserta</h2>
                        <p className="mt-1 text-xs text-slate-500">
                            Menampilkan {records.data.length} baris pada halaman ini.
                        </p>
                    </div>
                    <table className="w-full min-w-[1050px] text-left text-sm">
                        <thead className="border-b bg-slate-50 text-xs text-slate-500">
                            <tr>
                                <th className="p-3">Nama</th>
                                <th className="p-3">Nomor register</th>
                                {scope === 'fakultas' && <th className="p-3">Program studi</th>}
                                <th className="p-3">Periode</th>
                                <th className="p-3">Pembayaran</th>
                                <th className="p-3">Pendaftaran</th>
                                <th className="p-3">SRQ-20</th>
                                <th className="p-3">Hasil SPK</th>
                                <th className="p-3">Evaluasi dokter</th>
                            </tr>
                        </thead>
                        <tbody>
                            {records.data.length > 0 ? (
                                records.data.map((record) => (
                                    <tr key={record.nomor_register} className="border-b last:border-0">
                                        <td className="p-3 font-medium">{record.nama}</td>
                                        <td className="p-3">{record.nomor_register}</td>
                                        {scope === 'fakultas' && (
                                            <td className="p-3">{record.program_studi}</td>
                                        )}
                                        <td className="p-3">{record.periode}</td>
                                        <td className="p-3">{record.status_pembayaran}</td>
                                        <td className="p-3">{record.status_pendaftaran}</td>
                                        <td className="p-3">{record.status_srq20}</td>
                                        <td className="p-3">{record.hasil_spk}</td>
                                        <td className="p-3">{record.evaluasi_dokter}</td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td
                                        colSpan={scope === 'fakultas' ? 9 : 8}
                                        className="p-10 text-center text-slate-500"
                                    >
                                        Tidak ada data pada filter ini.
                                    </td>
                                </tr>
                            )}
                        </tbody>
                    </table>
                    {records.links.length > 3 && (
                        <nav
                            aria-label="Pagination laporan"
                            className="flex flex-wrap gap-2 border-t p-4"
                        >
                            {records.links.map((link, index) => (
                                <Link
                                    key={`${link.label}-${index}`}
                                    href={link.url ?? '#'}
                                    preserveScroll
                                    className={`rounded-md border px-3 py-1.5 text-sm ${
                                        link.active
                                            ? 'border-[#B5000B] bg-[#B5000B] text-white'
                                            : 'text-slate-600 hover:bg-slate-50'
                                    } ${!link.url ? 'pointer-events-none opacity-50' : ''}`}
                                    dangerouslySetInnerHTML={{ __html: link.label }}
                                />
                            ))}
                        </nav>
                    )}
                </section>
            </main>
        </>
    );
}
