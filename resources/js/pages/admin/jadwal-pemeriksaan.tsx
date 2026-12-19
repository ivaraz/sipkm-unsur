import { Head, Link, router, useForm } from "@inertiajs/react";
import { CalendarClock, Pencil, Plus, Trash2, X } from "lucide-react";
import { useState } from "react";
import { toast } from "sonner";

interface Period {
    id_periode: number;
    nama_periode: string;
    tahun: number;
}

interface Schedule {
    id: number;
    id_periode: number;
    nama_periode: string;
    tahun: number;
    tanggal_pemeriksaan: string;
    jam: string;
    lokasi: string;
    jumlah_pendaftar: number;
}

interface Props {
    schedules: {
        data: Schedule[];
        links: { url: string | null; label: string; active: boolean }[];
    };
    periods: Period[];
    scheduleOptions: {
        id: number;
        id_periode: number;
        tanggal_pemeriksaan: string;
        jam: string;
        lokasi: string;
    }[];
    registrations: {
        id: number;
        nama: string;
        nomor_register: string;
        id_periode: number;
        nama_periode: string;
        id_jadwal: number | null;
    }[];
}

type ScheduleForm = {
    id_periode: string;
    tanggal_pemeriksaan: string;
    jam: string;
    lokasi: string;
};

const blankSchedule = (periods: Period[]): ScheduleForm => ({
    id_periode: periods[0]?.id_periode.toString() ?? "",
    tanggal_pemeriksaan: "",
    jam: "",
    lokasi: "",
});

export default function JadwalPemeriksaan({ schedules, periods, registrations, scheduleOptions }: Props) {
    const form = useForm<ScheduleForm>(blankSchedule(periods));

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.post("/admin/jadwal-pemeriksaan", {
            onSuccess: () => {
                toast.success("Jadwal pemeriksaan berhasil ditambahkan.");
                form.reset();
                form.setData(blankSchedule(periods));
            },
        });
    };

    return (
        <>
            <Head title="Pengelolaan Jadwal Pemeriksaan" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/admin/jadwal-pemeriksaan" className="text-xl font-bold text-[#93000A]">SiPKM Admin</Link>
                </header>
                <main className="mx-auto w-full max-w-[1200px] px-5 py-8 md:px-10">
                    <div className="flex items-start gap-3">
                        <CalendarClock className="mt-1 text-[#B5000B]" size={24} />
                        <div>
                            <h1 className="text-2xl font-bold">Pengelolaan Jadwal Pemeriksaan</h1>
                            <p className="mt-1 text-sm text-slate-500">Atur tanggal, waktu, lokasi, dan periode pemeriksaan.</p>
                        </div>
                    </div>

                    {periods.length === 0 ? (
                        <section className="mt-6 rounded-xl border border-amber-200 bg-amber-50 p-5 text-sm text-amber-900">
                            Belum ada periode PMB. Buat periode sebelum menambahkan jadwal.
                            <Link href="/admin/periode-pmb" className="ml-1 font-semibold underline">Kelola periode</Link>
                        </section>
                    ) : (
                        <form onSubmit={submit} className="mt-6 rounded-xl border bg-white p-5">
                            <h2 className="flex items-center gap-2 font-bold"><Plus size={18} />Tambah jadwal</h2>
                            <ScheduleFields data={form.data} setData={form.setData} errors={form.errors} periods={periods} />
                            <button type="submit" disabled={form.processing} className="mt-5 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                                {form.processing ? "Menyimpan..." : "Simpan jadwal"}
                            </button>
                        </form>
                    )}

                    <section className="mt-6 space-y-3">
                        {schedules.data.length ? schedules.data.map((schedule) => (
                            <ScheduleRow key={schedule.id} schedule={schedule} periods={periods} />
                        )) : (
                            <div className="rounded-xl border border-dashed bg-white p-10 text-center text-sm text-slate-500">Belum ada jadwal pemeriksaan.</div>
                        )}
                    </section>

                    <section className="mt-8">
                        <h2 className="text-lg font-bold">Penjadwalan mahasiswa</h2>
                        <p className="mt-1 text-sm text-slate-500">Hanya pendaftaran Klinik UNSUR dengan pembayaran tervalidasi yang tersedia.</p>
                        <div className="mt-4 space-y-3">
                            {registrations.length ? registrations.map((registration) => (
                                <RegistrationRow key={registration.id} registration={registration} schedules={scheduleOptions} />
                            )) : (
                                <div className="rounded-xl border border-dashed bg-white p-8 text-center text-sm text-slate-500">Tidak ada pendaftaran yang menunggu penjadwalan.</div>
                            )}
                        </div>
                    </section>

                    {schedules.links.length > 3 && (
                        <nav className="mt-5 flex flex-wrap gap-2">
                            {schedules.links.map((link, index) => (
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

function RegistrationRow({
    registration,
    schedules,
}: {
    registration: Props["registrations"][number];
    schedules: Props["scheduleOptions"];
}) {
    const choices = schedules.filter((schedule) => schedule.id_periode === registration.id_periode);
    const form = useForm({ id_jadwal: registration.id_jadwal?.toString() ?? choices[0]?.id.toString() ?? "" });

    const assign = (event: React.FormEvent) => {
        event.preventDefault();
        form.patch(`/admin/pendaftaran-pemeriksaan/${registration.id}/jadwal`, {
            preserveScroll: true,
            onSuccess: () => toast.success("Mahasiswa berhasil dijadwalkan."),
        });
    };

    return (
        <form onSubmit={assign} className="grid grid-cols-1 gap-4 rounded-xl border bg-white p-4 sm:grid-cols-[1fr_1fr_auto] sm:items-center">
            <div>
                <p className="font-semibold">{registration.nama}</p>
                <p className="mt-1 text-xs text-slate-500">{registration.nomor_register} · {registration.nama_periode}</p>
            </div>
            {choices.length ? (
                <select value={form.data.id_jadwal} onChange={(event) => form.setData("id_jadwal", event.target.value)} className="rounded-lg border bg-white px-3 py-2 text-sm">
                    {choices.map((schedule) => <option key={schedule.id} value={schedule.id}>{schedule.tanggal_pemeriksaan} · {schedule.jam} · {schedule.lokasi}</option>)}
                </select>
            ) : (
                <p className="text-sm text-amber-700">Tidak ada jadwal pada periode ini.</p>
            )}
            <button type="submit" disabled={!choices.length || form.processing} className="rounded-lg bg-[#B5000B] px-4 py-2 text-sm font-semibold text-white disabled:opacity-50">
                {form.processing ? "Menyimpan..." : registration.id_jadwal ? "Perbarui jadwal" : "Jadwalkan"}
            </button>
            {form.errors.id_jadwal && <p className="text-xs text-red-600 sm:col-span-3">{form.errors.id_jadwal}</p>}
        </form>
    );
}

function ScheduleRow({ schedule, periods }: { schedule: Schedule; periods: Period[] }) {
    const [editing, setEditing] = useState(false);
    const form = useForm<ScheduleForm>({
        id_periode: schedule.id_periode.toString(),
        tanggal_pemeriksaan: schedule.tanggal_pemeriksaan,
        jam: schedule.jam,
        lokasi: schedule.lokasi,
    });

    const save = (event: React.FormEvent) => {
        event.preventDefault();
        form.patch(`/admin/jadwal-pemeriksaan/${schedule.id}`, {
            preserveScroll: true,
            onSuccess: () => {
                setEditing(false);
                toast.success("Jadwal pemeriksaan berhasil diperbarui.");
            },
        });
    };

    const remove = () => {
        if (!window.confirm(`Hapus jadwal ${schedule.tanggal_pemeriksaan} pukul ${schedule.jam}?`)) return;
        router.delete(`/admin/jadwal-pemeriksaan/${schedule.id}`, {
            preserveScroll: true,
            onSuccess: () => toast.success("Jadwal pemeriksaan berhasil dihapus."),
            onError: (errors) => toast.error(errors.jadwal ?? "Jadwal tidak dapat dihapus."),
        });
    };

    return (
        <article className="rounded-xl border bg-white p-5">
            {editing ? (
                <form onSubmit={save}>
                    <div className="flex items-center justify-between">
                        <h2 className="font-bold">Edit jadwal</h2>
                        <button type="button" onClick={() => setEditing(false)} aria-label="Batal edit"><X size={18} /></button>
                    </div>
                    <ScheduleFields data={form.data} setData={form.setData} errors={form.errors} periods={periods} />
                    <button type="submit" disabled={form.processing} className="mt-4 rounded-lg bg-[#B5000B] px-4 py-2 text-sm font-semibold text-white disabled:opacity-60">Simpan perubahan</button>
                </form>
            ) : (
                <div className="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                    <div>
                        <h2 className="font-bold">{schedule.nama_periode} {schedule.tahun}</h2>
                        <p className="mt-1 text-sm text-slate-600">{schedule.tanggal_pemeriksaan} · {schedule.jam} · {schedule.lokasi}</p>
                        <p className="mt-2 text-xs text-slate-500">{schedule.jumlah_pendaftar} pendaftar terhubung</p>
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

function ScheduleFields({
    data,
    setData,
    errors,
    periods,
}: {
    data: ScheduleForm;
    setData: (key: keyof ScheduleForm, value: string) => void;
    errors: Partial<Record<keyof ScheduleForm, string>>;
    periods: Period[];
}) {
    return (
        <div className="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <label className="text-sm font-medium">
                Periode
                <select value={data.id_periode} onChange={(event) => setData("id_periode", event.target.value)} className="mt-1.5 w-full rounded-lg border bg-white px-3 py-2 text-sm" required>
                    {periods.map((period) => <option key={period.id_periode} value={period.id_periode}>{period.nama_periode} {period.tahun}</option>)}
                </select>
                {errors.id_periode && <span className="mt-1 block text-xs text-red-600">{errors.id_periode}</span>}
            </label>
            <Field label="Tanggal pemeriksaan" name="tanggal_pemeriksaan" type="date" value={data.tanggal_pemeriksaan} onChange={(value) => setData("tanggal_pemeriksaan", value)} error={errors.tanggal_pemeriksaan} />
            <Field label="Jam" name="jam" type="time" value={data.jam} onChange={(value) => setData("jam", value)} error={errors.jam} />
            <Field label="Lokasi" name="lokasi" type="text" value={data.lokasi} onChange={(value) => setData("lokasi", value)} error={errors.lokasi} />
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
