import { Head, Link, router, useForm } from "@inertiajs/react";
import { Edit3, Search, Trash2, UserPlus, X } from "lucide-react";
import { useState } from "react";
import { toast } from "sonner";

interface Participant {
    id: number;
    name: string;
    username: string;
    email: string;
    status_akun: "aktif" | "nonaktif";
    profil_lengkap: boolean;
    nomor_register: string | null;
    nomor_ktp: string | null;
    nisn: string | null;
    jenis_kelamin: "laki-laki" | "perempuan" | null;
    tempat_lahir: string | null;
    tanggal_lahir: string | null;
    alamat: string | null;
    nomor_telepon: string | null;
    id_prodi: number | null;
    id_periode: number | null;
    program_studi: string | null;
    periode: string | null;
}

interface Option {
    id_prodi?: number;
    id_periode?: number;
    nama_prodi?: string;
    nama_periode?: string;
    tahun?: number;
    jenjang?: string;
}

interface Props {
    participants: {
        data: Participant[];
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: { search: string; status: string };
    programStudies: Option[];
    periods: Option[];
}

type ParticipantForm = {
    name: string;
    username: string;
    email: string;
    password: string;
    status_akun: "aktif" | "nonaktif";
    id_prodi: string;
    id_periode: string;
    nomor_register: string;
    nomor_ktp: string;
    nisn: string;
    jenis_kelamin: "laki-laki" | "perempuan";
    tempat_lahir: string;
    tanggal_lahir: string;
    alamat: string;
    nomor_telepon: string;
};

const blankForm = (props: Props): ParticipantForm => ({
    name: "",
    username: "",
    email: "",
    password: "",
    status_akun: "aktif",
    id_prodi: props.programStudies[0]?.id_prodi?.toString() ?? "",
    id_periode: props.periods[0]?.id_periode?.toString() ?? "",
    nomor_register: "",
    nomor_ktp: "",
    nisn: "",
    jenis_kelamin: "laki-laki",
    tempat_lahir: "",
    tanggal_lahir: "",
    alamat: "",
    nomor_telepon: "",
});

export default function Peserta(props: Props) {
    const [editing, setEditing] = useState<Participant | null>(null);
    const filterForm = useForm({ search: props.filters.search, status: props.filters.status });
    const form = useForm<ParticipantForm>(blankForm(props));

    const applyFilters = (event: React.FormEvent) => {
        event.preventDefault();
        router.get("/admin/peserta", filterForm.data, { preserveState: true });
    };

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.post("/admin/peserta", {
            onSuccess: () => {
                toast.success("Peserta mahasiswa berhasil ditambahkan.");
                form.reset();
                form.setData(blankForm(props));
            },
        });
    };

    return (
        <>
            <Head title="Pengelolaan Peserta Mahasiswa" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/admin/peserta" className="text-xl font-bold text-[#93000A]">SiPKM Admin</Link>
                </header>
                <main className="mx-auto w-full max-w-[1400px] px-5 py-8 md:px-10">
                    <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
                        <div>
                            <h1 className="text-2xl font-bold">Pengelolaan Peserta / Mahasiswa</h1>
                            <p className="mt-1 text-sm text-slate-500">Kelola akun dan data peserta PMB.</p>
                        </div>
                        <Link href="/admin/import-pmb" className="inline-flex items-center justify-center rounded-lg border border-[#B5000B] px-4 py-2.5 text-sm font-semibold text-[#B5000B]">
                            Import CSV PMB
                        </Link>
                    </div>

                    <form onSubmit={submit} className="mt-6 rounded-xl border bg-white p-5">
                        <h2 className="flex items-center gap-2 font-bold"><UserPlus size={18} />Tambah peserta</h2>
                        <ParticipantFields form={form} programStudies={props.programStudies} periods={props.periods} requirePassword />
                        <button type="submit" disabled={form.processing} className="mt-5 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                            {form.processing ? "Menyimpan..." : "Simpan peserta"}
                        </button>
                    </form>

                    <form onSubmit={applyFilters} className="mt-6 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 sm:grid-cols-[1fr_180px_auto]">
                        <label className="relative">
                            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={17} />
                            <input
                                value={filterForm.data.search}
                                onChange={(event) => filterForm.setData("search", event.target.value)}
                                placeholder="Cari nama, username, email, atau nomor register"
                                className="w-full rounded-lg border px-9 py-2.5 text-sm"
                            />
                        </label>
                        <select value={filterForm.data.status} onChange={(event) => filterForm.setData("status", event.target.value)} className="rounded-lg border bg-white px-3 py-2.5 text-sm">
                            <option value="">Semua status</option>
                            <option value="aktif">Aktif</option>
                            <option value="nonaktif">Nonaktif</option>
                        </select>
                        <button type="submit" className="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    </form>

                    <section className="mt-5 space-y-3">
                        {props.participants.data.length ? props.participants.data.map((participant) => (
                            <ParticipantRow
                                key={participant.id}
                                participant={participant}
                                programStudies={props.programStudies}
                                periods={props.periods}
                                editing={editing?.id === participant.id}
                                onEdit={() => setEditing(participant)}
                                onCancel={() => setEditing(null)}
                            />
                        )) : (
                            <div className="rounded-xl border border-dashed bg-white p-10 text-center text-sm text-slate-500">Belum ada data peserta mahasiswa.</div>
                        )}
                    </section>

                    {props.participants.links.length > 3 && (
                        <nav className="mt-5 flex flex-wrap gap-2">
                            {props.participants.links.map((link, index) => (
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

function ParticipantRow({
    participant,
    programStudies,
    periods,
    editing,
    onEdit,
    onCancel,
}: {
    participant: Participant;
    programStudies: Option[];
    periods: Option[];
    editing: boolean;
    onEdit: () => void;
    onCancel: () => void;
}) {
    const form = useForm<ParticipantForm>({
        name: participant.name,
        username: participant.username,
        email: participant.email,
        password: "",
        status_akun: participant.status_akun,
        id_prodi: participant.id_prodi?.toString() ?? "",
        id_periode: participant.id_periode?.toString() ?? "",
        nomor_register: participant.nomor_register ?? "",
        nomor_ktp: participant.nomor_ktp ?? "",
        nisn: participant.nisn ?? "",
        jenis_kelamin: participant.jenis_kelamin ?? "laki-laki",
        tempat_lahir: participant.tempat_lahir ?? "",
        tanggal_lahir: participant.tanggal_lahir ?? "",
        alamat: participant.alamat ?? "",
        nomor_telepon: participant.nomor_telepon ?? "",
    });

    const save = (event: React.FormEvent) => {
        event.preventDefault();
        form.patch(`/admin/peserta/${participant.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                onCancel();
                toast.success("Data peserta berhasil diperbarui.");
            },
        });
    };

    const remove = () => {
        if (!window.confirm(`Hapus peserta ${participant.name}?`)) return;
        router.delete(`/admin/peserta/${participant.id}`, {
            preserveScroll: true,
            onSuccess: () => toast.success("Peserta berhasil dihapus."),
            onError: (errors) => toast.error(errors.peserta ?? "Peserta tidak dapat dihapus."),
        });
    };

    if (editing) {
        return (
            <article className="rounded-xl border bg-white p-5">
                <div className="flex items-center justify-between">
                    <h2 className="font-bold">Edit peserta</h2>
                    <button type="button" onClick={onCancel} aria-label="Batal edit"><X size={18} /></button>
                </div>
                <form onSubmit={save}>
                    <ParticipantFields form={form} programStudies={programStudies} periods={periods} requirePassword={false} />
                    <button type="submit" disabled={form.processing} className="mt-5 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">Simpan perubahan</button>
                </form>
            </article>
        );
    }

    return (
        <article className="grid grid-cols-1 gap-4 rounded-xl border bg-white p-5 md:grid-cols-[1fr_1fr_auto] md:items-center">
            <div>
                <div className="flex flex-wrap items-center gap-2">
                    <h2 className="font-bold">{participant.name}</h2>
                    <span className={`rounded-full px-2.5 py-1 text-xs font-semibold ${participant.status_akun === "aktif" ? "bg-emerald-50 text-emerald-700" : "bg-slate-100 text-slate-600"}`}>
                        {participant.status_akun === "aktif" ? "Aktif" : "Nonaktif"}
                    </span>
                    {!participant.profil_lengkap && (
                        <span className="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">
                            Profil belum lengkap
                        </span>
                    )}
                </div>
                <p className="mt-1 text-sm text-slate-500">{participant.nomor_register ?? "-"} · {participant.program_studi ?? "-"}</p>
            </div>
            <div className="text-sm">
                <p>{participant.email}</p>
                <p className="mt-1 text-xs text-slate-500">{participant.username} · {participant.periode ?? "-"}</p>
            </div>
            <div className="flex gap-2">
                <button type="button" onClick={onEdit} className="inline-flex items-center gap-2 rounded-lg border px-3 py-2 text-sm font-semibold"><Edit3 size={15} />Edit</button>
                <button type="button" onClick={remove} className="inline-flex items-center gap-2 rounded-lg border border-rose-200 px-3 py-2 text-sm font-semibold text-rose-700"><Trash2 size={15} />Hapus</button>
            </div>
        </article>
    );
}

function ParticipantFields({
    form,
    programStudies,
    periods,
    requirePassword,
}: {
    form: ReturnType<typeof useForm<ParticipantForm>>;
    programStudies: Option[];
    periods: Option[];
    requirePassword: boolean;
}) {
    const set = form.setData;
    const data = form.data;
    const errors = form.errors;

    return (
        <div className="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
            <Field label="Nama" value={data.name} onChange={(value) => set("name", value)} error={errors.name} />
            <Field label="Username" value={data.username} onChange={(value) => set("username", value)} error={errors.username} />
            <Field label="Email" type="email" value={data.email} onChange={(value) => set("email", value)} error={errors.email} />
            <Field label={requirePassword ? "Password" : "Password baru (opsional)"} type="password" value={data.password} onChange={(value) => set("password", value)} error={errors.password} required={requirePassword} />
            <SelectField label="Status akun" value={data.status_akun} onChange={(value) => set("status_akun", value as "aktif" | "nonaktif")} options={[["aktif", "Aktif"], ["nonaktif", "Nonaktif"]]} error={errors.status_akun} />
            <SelectField label="Program studi" value={data.id_prodi} onChange={(value) => set("id_prodi", value)} options={programStudies.map((item) => [String(item.id_prodi), `${item.nama_prodi} (${item.jenjang})`])} error={errors.id_prodi} />
            <SelectField label="Periode PMB" value={data.id_periode} onChange={(value) => set("id_periode", value)} options={periods.map((item) => [String(item.id_periode), `${item.nama_periode} ${item.tahun}`])} error={errors.id_periode} />
            <Field label="Nomor register" value={data.nomor_register} onChange={(value) => set("nomor_register", value)} error={errors.nomor_register} />
            <Field label="Nomor KTP" value={data.nomor_ktp} onChange={(value) => set("nomor_ktp", value)} error={errors.nomor_ktp} />
            <Field label="NISN" value={data.nisn} onChange={(value) => set("nisn", value)} error={errors.nisn} />
            <SelectField label="Jenis kelamin" value={data.jenis_kelamin} onChange={(value) => set("jenis_kelamin", value as "laki-laki" | "perempuan")} options={[["laki-laki", "Laki-laki"], ["perempuan", "Perempuan"]]} error={errors.jenis_kelamin} />
            <Field label="Tempat lahir" value={data.tempat_lahir} onChange={(value) => set("tempat_lahir", value)} error={errors.tempat_lahir} />
            <Field label="Tanggal lahir" type="date" value={data.tanggal_lahir} onChange={(value) => set("tanggal_lahir", value)} error={errors.tanggal_lahir} />
            <Field label="Nomor telepon" value={data.nomor_telepon} onChange={(value) => set("nomor_telepon", value)} error={errors.nomor_telepon} />
            <label className="text-sm font-medium md:col-span-2 lg:col-span-3">
                Alamat
                <textarea rows={3} value={data.alamat} onChange={(event) => set("alamat", event.target.value)} className="mt-1.5 w-full rounded-lg border px-3 py-2 text-sm" required />
                {errors.alamat && <span className="mt-1 block text-xs text-red-600">{errors.alamat}</span>}
            </label>
        </div>
    );
}

function Field({
    label,
    type = "text",
    value,
    onChange,
    error,
    required = true,
}: {
    label: string;
    type?: string;
    value: string;
    onChange: (value: string) => void;
    error?: string;
    required?: boolean;
}) {
    return (
        <label className="text-sm font-medium">
            {label}
            <input
                type={type}
                value={value}
                onChange={(event) => onChange(event.target.value)}
                className="mt-1.5 w-full rounded-lg border px-3 py-2 text-sm"
                required={required}
            />
            {error && <span className="mt-1 block text-xs text-red-600">{error}</span>}
        </label>
    );
}

function SelectField({
    label,
    value,
    onChange,
    options,
    error,
}: {
    label: string;
    value: string;
    onChange: (value: string) => void;
    options: [string, string][];
    error?: string;
}) {
    return (
        <label className="text-sm font-medium">
            {label}
            <select
                value={value}
                onChange={(event) => onChange(event.target.value)}
                className="mt-1.5 w-full rounded-lg border bg-white px-3 py-2 text-sm"
                required
            >
                {options.map(([optionValue, optionLabel]) => (
                    <option key={optionValue} value={optionValue}>{optionLabel}</option>
                ))}
            </select>
            {error && <span className="mt-1 block text-xs text-red-600">{error}</span>}
        </label>
    );
}
