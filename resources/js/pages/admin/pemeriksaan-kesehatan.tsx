import { Head, Link, router, useForm } from "@inertiajs/react";
import { Search, Stethoscope } from "lucide-react";
import { toast } from "sonner";

interface Examination {
    id: number;
    nama: string;
    nomor_register: string;
    program_studi: string | null;
    metode_pemeriksaan: "klinik_unsur" | "klinik_luar";
    tanggal_pemeriksaan: string | null;
    tinggi_badan: string | null;
    berat_badan: string | null;
    imt: string | null;
    tekanan_darah: string | null;
    tekanan_sistolik: number | null;
    tekanan_diastolik: number | null;
    petugas: string | null;
    jumlah_bukti: number;
    jumlah_verifikasi: number;
    lengkap: boolean;
}

interface Props {
    examinations: {
        data: Examination[];
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: { search: string; status: string };
}

export default function PemeriksaanKesehatan({ examinations, filters }: Props) {
    const filter = useForm({ search: filters.search, status: filters.status });

    const applyFilters = (event: React.FormEvent) => {
        event.preventDefault();
        router.get("/admin/pemeriksaan-kesehatan", filter.data, { preserveState: true });
    };

    return (
        <>
            <Head title="Pengelolaan Data Pemeriksaan" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/admin/pemeriksaan-kesehatan" className="text-xl font-bold text-[#93000A]">SiPKM Admin</Link>
                </header>
                <main className="mx-auto w-full max-w-[1400px] px-5 py-8 md:px-10">
                    <div className="flex items-start gap-3">
                        <Stethoscope className="mt-1 text-[#B5000B]" size={24} />
                        <div>
                            <h1 className="text-2xl font-bold">Pengelolaan Data Pemeriksaan</h1>
                            <p className="mt-1 text-sm text-slate-500">Tinjau dan koreksi data pemeriksaan kesehatan yang tersimpan.</p>
                        </div>
                    </div>

                    <form onSubmit={applyFilters} className="mt-6 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 sm:grid-cols-[1fr_180px_auto]">
                        <label className="relative">
                            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={17} />
                            <input
                                value={filter.data.search}
                                onChange={(event) => filter.setData("search", event.target.value)}
                                placeholder="Cari nama atau nomor register"
                                className="w-full rounded-lg border px-9 py-2.5 text-sm"
                            />
                        </label>
                        <select
                            value={filter.data.status}
                            onChange={(event) => filter.setData("status", event.target.value)}
                            className="rounded-lg border bg-white px-3 py-2.5 text-sm"
                        >
                            <option value="">Semua kelengkapan</option>
                            <option value="lengkap">Lengkap</option>
                            <option value="belum_lengkap">Belum lengkap</option>
                        </select>
                        <button type="submit" className="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    </form>

                    <section className="mt-5 space-y-3">
                        {examinations.data.length ? examinations.data.map((exam) => (
                            <ExaminationRow key={exam.id} examination={exam} />
                        )) : (
                            <div className="rounded-xl border border-dashed bg-white p-10 text-center text-sm text-slate-500">Belum ada data pemeriksaan.</div>
                        )}
                    </section>

                    {examinations.links.length > 3 && (
                        <nav className="mt-5 flex flex-wrap gap-2">
                            {examinations.links.map((link, index) => (
                                <Link
                                    key={index}
                                    href={link.url ?? "#"}
                                    preserveScroll
                                    className={`rounded-lg border px-3 py-2 text-sm ${link.active ? "bg-[#B5000B] text-white" : "bg-white"}`}
                                >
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

function ExaminationRow({ examination }: { examination: Examination }) {
    const form = useForm({
        tanggal_pemeriksaan: examination.tanggal_pemeriksaan ?? "",
        tinggi_badan: examination.tinggi_badan ?? "",
        berat_badan: examination.berat_badan ?? "",
        tekanan_sistolik: examination.tekanan_sistolik?.toString() ?? "",
        tekanan_diastolik: examination.tekanan_diastolik?.toString() ?? "",
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.patch(`/admin/pemeriksaan-kesehatan/${examination.id}`, {
            preserveScroll: true,
            onSuccess: () => toast.success("Data pemeriksaan berhasil diperbarui."),
        });
    };

    const height = Number(form.data.tinggi_badan);
    const weight = Number(form.data.berat_badan);
    const bmi = height > 0 && weight > 0
        ? (weight / ((height / 100) ** 2)).toFixed(2)
        : examination.imt ?? "—";

    return (
        <article className="rounded-xl border bg-white p-5">
            <div className="flex flex-col justify-between gap-3 sm:flex-row sm:items-start">
                <div>
                    <div className="flex flex-wrap items-center gap-2">
                        <h2 className="font-bold">{examination.nama}</h2>
                        <span className={`rounded-full px-2.5 py-1 text-xs font-semibold ${examination.lengkap ? "bg-emerald-50 text-emerald-700" : "bg-amber-50 text-amber-700"}`}>
                            {examination.lengkap ? "Lengkap" : "Belum lengkap"}
                        </span>
                    </div>
                    <p className="mt-1 text-sm text-slate-500">
                        {examination.nomor_register} · {examination.program_studi ?? "-"} · {examination.metode_pemeriksaan === "klinik_unsur" ? "Klinik UNSUR" : "Klinik luar"}
                    </p>
                    <p className="mt-1 text-xs text-slate-500">
                        {examination.jumlah_bukti} bukti · {examination.jumlah_verifikasi} riwayat verifikasi
                        {examination.petugas ? ` · Petugas ${examination.petugas}` : ""}
                    </p>
                </div>
            </div>

            <form onSubmit={submit} className="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-5">
                <Field label="Tanggal" type="date" value={form.data.tanggal_pemeriksaan} onChange={(value) => form.setData("tanggal_pemeriksaan", value)} error={form.errors.tanggal_pemeriksaan} />
                <Field label="Tinggi (cm)" type="number" value={form.data.tinggi_badan} onChange={(value) => form.setData("tinggi_badan", value)} error={form.errors.tinggi_badan} />
                <Field label="Berat (kg)" type="number" value={form.data.berat_badan} onChange={(value) => form.setData("berat_badan", value)} error={form.errors.berat_badan} />
                <Field label="Sistolik" type="number" value={form.data.tekanan_sistolik} onChange={(value) => form.setData("tekanan_sistolik", value)} error={form.errors.tekanan_sistolik} />
                <Field label="Diastolik" type="number" value={form.data.tekanan_diastolik} onChange={(value) => form.setData("tekanan_diastolik", value)} error={form.errors.tekanan_diastolik} />
                <div className="text-sm">
                    <p className="font-medium">IMT</p>
                    <p className="mt-1.5 rounded-lg border bg-slate-50 px-3 py-2 text-sm font-bold">{bmi}</p>
                </div>
                <div className="md:col-span-2 lg:col-span-5">
                    <button type="submit" disabled={form.processing} className="rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                        {form.processing ? "Menyimpan..." : "Simpan perubahan"}
                    </button>
                </div>
            </form>
        </article>
    );
}

function Field({
    label,
    type = "text",
    value,
    onChange,
    error,
}: {
    label: string;
    type?: string;
    value: string;
    onChange: (value: string) => void;
    error?: string;
}) {
    return (
        <label className="text-sm font-medium">
            {label}
            <input
                type={type}
                value={value}
                onChange={(event) => onChange(event.target.value)}
                max={type === "date" ? new Date().toISOString().slice(0, 10) : undefined}
                step={type === "number" ? "0.01" : undefined}
                className="mt-1.5 w-full rounded-lg border px-3 py-2 text-sm"
            />
            {error && <span className="mt-1 block text-xs text-red-600">{error}</span>}
        </label>
    );
}
