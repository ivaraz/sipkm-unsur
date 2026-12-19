import { Head, Link, router, useForm } from "@inertiajs/react";
import { CalendarRange, Pencil, Plus, Trash2, X } from "lucide-react";
import { useState } from "react";
import { toast } from "sonner";

interface Period {
    id: number;
    nama_periode: string;
    tahun: number;
    tanggal_mulai: string;
    tanggal_selesai: string;
    jumlah_mahasiswa: number;
    jumlah_jadwal: number;
}

interface Props {
    periods: {
        data: Period[];
        links: { url: string | null; label: string; active: boolean }[];
    };
}

type PeriodForm = {
    nama_periode: string;
    tahun: string;
    tanggal_mulai: string;
    tanggal_selesai: string;
};

const emptyPeriod: PeriodForm = {
    nama_periode: "",
    tahun: new Date().getFullYear().toString(),
    tanggal_mulai: "",
    tanggal_selesai: "",
};

export default function PeriodePMB({ periods }: Props) {
    const form = useForm<PeriodForm>(emptyPeriod);

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.post("/admin/periode-pmb", {
            onSuccess: () => {
                toast.success("Periode PMB berhasil ditambahkan.");
                form.reset();
                form.setData("tahun", new Date().getFullYear().toString());
            },
        });
    };

    return (
        <>
            <Head title="Pengelolaan Periode PMB" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/admin/periode-pmb" className="text-xl font-bold text-[#93000A]">SiPKM Admin</Link>
                </header>
                <main className="mx-auto w-full max-w-[1200px] px-5 py-8 md:px-10">
                    <div className="flex items-start gap-3">
                        <CalendarRange className="mt-1 text-[#B5000B]" size={24} />
                        <div>
                            <h1 className="text-2xl font-bold">Pengelolaan Periode PMB</h1>
                            <p className="mt-1 text-sm text-slate-500">Buat dan perbarui periode penerimaan mahasiswa baru.</p>
                        </div>
                    </div>

                    <form onSubmit={submit} className="mt-6 rounded-xl border bg-white p-5">
                        <h2 className="flex items-center gap-2 font-bold"><Plus size={18} />Tambah periode</h2>
                        <PeriodFields data={form.data} setData={form.setData} errors={form.errors} />
                        <button type="submit" disabled={form.processing} className="mt-5 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                            {form.processing ? "Menyimpan..." : "Simpan periode"}
                        </button>
                    </form>

                    <section className="mt-6 space-y-3">
                        {periods.data.length ? periods.data.map((period) => (
                            <PeriodRow key={period.id} period={period} />
                        )) : (
                            <div className="rounded-xl border border-dashed bg-white p-10 text-center text-sm text-slate-500">Belum ada periode PMB.</div>
                        )}
                    </section>

                    {periods.links.length > 3 && (
                        <nav className="mt-5 flex flex-wrap gap-2">
                            {periods.links.map((link, index) => (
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

function PeriodRow({ period }: { period: Period }) {
    const [editing, setEditing] = useState(false);
    const form = useForm<PeriodForm>({
        nama_periode: period.nama_periode,
        tahun: period.tahun.toString(),
        tanggal_mulai: period.tanggal_mulai,
        tanggal_selesai: period.tanggal_selesai,
    });

    const save = (event: React.FormEvent) => {
        event.preventDefault();
        form.patch(`/admin/periode-pmb/${period.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                setEditing(false);
                toast.success("Periode PMB berhasil diperbarui.");
            },
        });
    };

    const remove = () => {
        if (!window.confirm(`Hapus periode ${period.nama_periode} ${period.tahun}?`)) return;
        router.delete(`/admin/periode-pmb/${period.id}`, {
            preserveScroll: true,
            onSuccess: () => toast.success("Periode PMB berhasil dihapus."),
            onError: (errors) => toast.error(errors.periode ?? "Periode tidak dapat dihapus."),
        });
    };

    return (
        <article className="rounded-xl border bg-white p-5">
            {editing ? (
                <form onSubmit={save}>
                    <div className="flex items-center justify-between">
                        <h2 className="font-bold">Edit periode</h2>
                        <button type="button" onClick={() => setEditing(false)} aria-label="Batal edit"><X size={18} /></button>
                    </div>
                    <PeriodFields data={form.data} setData={form.setData} errors={form.errors} />
                    <button type="submit" disabled={form.processing} className="mt-4 rounded-lg bg-[#B5000B] px-4 py-2 text-sm font-semibold text-white disabled:opacity-60">Simpan perubahan</button>
                </form>
            ) : (
                <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 className="font-bold">{period.nama_periode} {period.tahun}</h2>
                        <p className="mt-1 text-sm text-slate-500">{period.tanggal_mulai} – {period.tanggal_selesai}</p>
                        <p className="mt-2 text-xs text-slate-500">{period.jumlah_mahasiswa} mahasiswa · {period.jumlah_jadwal} jadwal</p>
                    </div>
                    <div className="flex gap-2">
                        <button type="button" onClick={() => setEditing(true)} className="inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-sm font-semibold"><Pencil size={15} />Edit</button>
                        <button type="button" onClick={remove} className="inline-flex items-center gap-2 rounded-lg border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700"><Trash2 size={15} />Hapus</button>
                    </div>
                </div>
            )}
        </article>
    );
}

function PeriodFields({
    data,
    setData,
    errors,
}: {
    data: PeriodForm;
    setData: (key: keyof PeriodForm, value: string) => void;
    errors: Partial<Record<keyof PeriodForm, string>>;
}) {
    return (
        <div className="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Field label="Nama periode" name="nama_periode" type="text" value={data.nama_periode} onChange={(value) => setData("nama_periode", value)} error={errors.nama_periode} />
            <Field label="Tahun" name="tahun" type="number" value={data.tahun} onChange={(value) => setData("tahun", value)} error={errors.tahun} />
            <Field label="Tanggal mulai" name="tanggal_mulai" type="date" value={data.tanggal_mulai} onChange={(value) => setData("tanggal_mulai", value)} error={errors.tanggal_mulai} />
            <Field label="Tanggal selesai" name="tanggal_selesai" type="date" value={data.tanggal_selesai} onChange={(value) => setData("tanggal_selesai", value)} error={errors.tanggal_selesai} />
        </div>
    );
}

function Field({ label, name, type, value, onChange, error }: {
    label: string;
    name: string;
    type: string;
    value: string;
    onChange: (value: string) => void;
    error?: string;
}) {
    return (
        <label className="text-sm font-medium">
            {label}
            <input name={name} type={type} value={value} onChange={(event) => onChange(event.target.value)} className="mt-1.5 w-full rounded-lg border px-3 py-2 text-sm" required />
            {error && <span className="mt-1 block text-xs text-red-600">{error}</span>}
        </label>
    );
}
