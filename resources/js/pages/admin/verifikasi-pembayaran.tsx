import { Head, Link, router, useForm } from "@inertiajs/react";
import { CheckCircle2, Download, Search, XCircle } from "lucide-react";

interface Payment {
    id: number;
    nama_mahasiswa: string;
    nomor_register: string;
    program_studi: string | null;
    jumlah_pembayaran: string;
    tanggal_pembayaran: string | null;
    metode_pembayaran: string;
    status_pembayaran: "menunggu" | "tervalidasi" | "ditolak";
    catatan: string | null;
    admin: string | null;
}

interface Props {
    payments: {
        data: Payment[];
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: { search: string | null; status: string | null };
}

const statusLabel = {
    menunggu: "Menunggu",
    tervalidasi: "Tervalidasi",
    ditolak: "Ditolak",
};

export default function VerifikasiPembayaran({ payments, filters }: Props) {
    const searchForm = useForm({ search: filters.search ?? "", status: filters.status ?? "" });

    const applyFilters = (event: React.FormEvent) => {
        event.preventDefault();
        router.get("/admin/verifikasi-pembayaran", {
            search: searchForm.data.search,
            status: searchForm.data.status,
        }, { preserveState: true });
    };

    return (
        <>
            <Head title="Validasi Pembayaran" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/admin/verifikasi-pembayaran" className="text-xl font-bold text-[#93000A]">SiPKM Admin</Link>
                </header>
                <main className="mx-auto w-full max-w-[1400px] px-5 py-8 md:px-10">
                    <h1 className="text-2xl font-bold">Validasi Pembayaran</h1>
                    <p className="mt-1 text-sm text-slate-500">Periksa bukti dan ubah status pembayaran mahasiswa.</p>

                    <form onSubmit={applyFilters} className="mt-6 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 sm:grid-cols-[1fr_180px_auto]">
                        <label className="relative">
                            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={17} />
                            <input
                                value={searchForm.data.search}
                                onChange={(event) => searchForm.setData("search", event.target.value)}
                                placeholder="Cari nama atau nomor register"
                                className="w-full rounded-lg border px-9 py-2.5 text-sm"
                            />
                        </label>
                        <select
                            value={searchForm.data.status}
                            onChange={(event) => searchForm.setData("status", event.target.value)}
                            className="rounded-lg border px-3 py-2.5 text-sm"
                        >
                            <option value="">Semua status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="tervalidasi">Tervalidasi</option>
                            <option value="ditolak">Ditolak</option>
                        </select>
                        <button type="submit" className="rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    </form>

                    <section className="mt-5 overflow-hidden rounded-xl border bg-white">
                        {payments.data.length ? (
                            <div className="divide-y">
                                {payments.data.map((payment) => (
                                    <PaymentRow key={payment.id} payment={payment} />
                                ))}
                            </div>
                        ) : (
                            <div className="p-10 text-center text-sm text-slate-500">Tidak ada data pembayaran.</div>
                        )}
                    </section>

                    {payments.links.length > 3 && (
                        <nav className="mt-5 flex flex-wrap gap-2">
                            {payments.links.map((link, index) => (
                                <Link
                                    key={index}
                                    href={link.url ?? "#"}
                                    className={`rounded-lg border px-3 py-2 text-sm ${link.active ? "bg-[#B5000B] text-white" : "bg-white"}`}
                                    preserveScroll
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

function PaymentRow({ payment }: { payment: Payment }) {
    const form = useForm({
        status_pembayaran: payment.status_pembayaran,
        catatan: payment.catatan ?? "",
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.patch(`/admin/pembayaran/${payment.id}`, { preserveScroll: true });
    };

    return (
        <article className="grid grid-cols-1 gap-5 p-5 lg:grid-cols-[1.2fr_0.8fr_1fr]">
            <div>
                <div className="flex flex-wrap items-center gap-2">
                    <h2 className="font-bold">{payment.nama_mahasiswa}</h2>
                    <span className="rounded-full bg-slate-100 px-2 py-1 text-xs">{statusLabel[payment.status_pembayaran]}</span>
                </div>
                <p className="mt-1 text-sm text-slate-500">{payment.nomor_register} · {payment.program_studi ?? "-"}</p>
                <dl className="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div><dt className="text-slate-500">Jumlah</dt><dd className="font-semibold">Rp {Number(payment.jumlah_pembayaran).toLocaleString("id-ID")}</dd></div>
                    <div><dt className="text-slate-500">Metode</dt><dd className="font-semibold">{payment.metode_pembayaran}</dd></div>
                </dl>
            </div>

            <a
                href={`/admin/pembayaran/${payment.id}/bukti`}
                className="flex h-24 items-center justify-center gap-2 rounded-lg border text-sm font-semibold text-[#93000A] hover:bg-red-50"
            >
                <Download size={17} />
                Unduh bukti
            </a>

            <form onSubmit={submit} className="rounded-lg bg-slate-50 p-3">
                <div className="grid grid-cols-2 gap-2">
                    <button
                        type="button"
                        onClick={() => form.setData("status_pembayaran", "tervalidasi")}
                        className={`flex items-center justify-center gap-2 rounded-lg border px-3 py-2 text-xs font-semibold ${form.data.status_pembayaran === "tervalidasi" ? "border-emerald-600 bg-emerald-50 text-emerald-700" : "bg-white"}`}
                    >
                        <CheckCircle2 size={15} />Valid
                    </button>
                    <button
                        type="button"
                        onClick={() => form.setData("status_pembayaran", "ditolak")}
                        className={`flex items-center justify-center gap-2 rounded-lg border px-3 py-2 text-xs font-semibold ${form.data.status_pembayaran === "ditolak" ? "border-rose-600 bg-rose-50 text-rose-700" : "bg-white"}`}
                    >
                        <XCircle size={15} />Tolak
                    </button>
                </div>
                <textarea
                    value={form.data.catatan}
                    onChange={(event) => form.setData("catatan", event.target.value)}
                    placeholder="Catatan validasi"
                    maxLength={1000}
                    className="mt-2 min-h-16 w-full rounded-lg border px-3 py-2 text-sm"
                />
                {form.errors.status_pembayaran && <p className="mt-1 text-xs text-red-600">{form.errors.status_pembayaran}</p>}
                <button type="submit" disabled={form.processing} className="mt-2 w-full rounded-lg bg-[#B5000B] px-3 py-2 text-xs font-semibold text-white disabled:opacity-60">
                    {form.processing ? "Memproses..." : "Simpan validasi"}
                </button>
            </form>
        </article>
    );
}
