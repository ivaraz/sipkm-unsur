import { Head, Link, router, useForm } from "@inertiajs/react";
import { CheckCircle2, Download, Search, XCircle } from "lucide-react";

interface Proof {
    id: number;
    nama_file: string;
    tanggal_upload: string;
    keterangan: string | null;
    nama_mahasiswa: string;
    nomor_register: string;
    program_studi: string | null;
    metode_pemeriksaan: "klinik_unsur" | "klinik_luar";
    status_verifikasi: "diterima" | "ditolak" | null;
    catatan_verifikasi: string | null;
    tanggal_verifikasi: string | null;
    verifikator: string | null;
}

interface Props {
    proofs: {
        data: Proof[];
        links: { url: string | null; label: string; active: boolean }[];
    };
    filters: { search: string | null };
}

export default function VerifikasiBuktiPemeriksaan({ proofs, filters }: Props) {
    const searchForm = useForm({ search: filters.search ?? "" });

    const applyFilter = (event: React.FormEvent) => {
        event.preventDefault();
        router.get("/admin/verifikasi-bukti-pemeriksaan", {
            search: searchForm.data.search,
        }, { preserveState: true });
    };

    return (
        <>
            <Head title="Verifikasi Bukti Pemeriksaan" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/admin/verifikasi-bukti-pemeriksaan" className="text-xl font-bold text-[#93000A]">SiPKM Admin</Link>
                </header>
                <main className="mx-auto w-full max-w-[1400px] px-5 py-8 md:px-10">
                    <h1 className="text-2xl font-bold">Verifikasi Bukti Pemeriksaan</h1>
                    <p className="mt-1 text-sm text-slate-500">Tinjau bukti pemeriksaan mandiri atau klinik luar.</p>

                    <form onSubmit={applyFilter} className="mt-6 flex gap-3 rounded-xl border bg-white p-4">
                        <label className="relative flex-1">
                            <Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={17} />
                            <input
                                value={searchForm.data.search}
                                onChange={(event) => searchForm.setData("search", event.target.value)}
                                placeholder="Cari nama, nomor register, atau nama file"
                                className="w-full rounded-lg border px-9 py-2.5 text-sm"
                            />
                        </label>
                        <button type="submit" className="rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white">Cari</button>
                    </form>

                    <section className="mt-5 overflow-hidden rounded-xl border bg-white">
                        {proofs.data.length ? (
                            <div className="divide-y">
                                {proofs.data.map((proof) => (
                                    <ProofRow key={proof.id} proof={proof} />
                                ))}
                            </div>
                        ) : (
                            <div className="p-10 text-center text-sm text-slate-500">Tidak ada bukti pemeriksaan.</div>
                        )}
                    </section>

                    {proofs.links.length > 3 && (
                        <nav className="mt-5 flex flex-wrap gap-2">
                            {proofs.links.map((link, index) => (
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

function ProofRow({ proof }: { proof: Proof }) {
    const form = useForm({
        status_verifikasi: proof.status_verifikasi ?? "diterima",
        catatan: proof.catatan_verifikasi ?? "",
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.patch(`/admin/bukti-pemeriksaan/${proof.id}`, { preserveScroll: true });
    };

    return (
        <article className="grid grid-cols-1 gap-5 p-5 lg:grid-cols-[1.2fr_0.8fr_1fr]">
            <div>
                <div className="flex flex-wrap items-center gap-2">
                    <h2 className="font-bold">{proof.nama_mahasiswa}</h2>
                    {proof.status_verifikasi && (
                        <span className={`rounded-full px-2 py-1 text-xs ${proof.status_verifikasi === "diterima" ? "bg-emerald-50 text-emerald-700" : "bg-rose-50 text-rose-700"}`}>
                            {proof.status_verifikasi === "diterima" ? "Diterima" : "Ditolak"}
                        </span>
                    )}
                </div>
                <p className="mt-1 text-sm text-slate-500">{proof.nomor_register} · {proof.program_studi ?? "-"}</p>
                <dl className="mt-4 grid grid-cols-2 gap-3 text-sm">
                    <div><dt className="text-slate-500">File</dt><dd className="font-semibold">{proof.nama_file}</dd></div>
                    <div><dt className="text-slate-500">Metode</dt><dd className="font-semibold">{proof.metode_pemeriksaan === "klinik_luar" ? "Klinik luar" : "Klinik UNSUR"}</dd></div>
                </dl>
            </div>

            <a href={`/admin/bukti-pemeriksaan/${proof.id}/download`} className="flex h-24 items-center justify-center gap-2 rounded-lg border text-sm font-semibold text-[#93000A] hover:bg-red-50">
                <Download size={17} />Unduh bukti
            </a>

            <form onSubmit={submit} className="rounded-lg bg-slate-50 p-3">
                <div className="grid grid-cols-2 gap-2">
                    <button type="button" onClick={() => form.setData("status_verifikasi", "diterima")} className={`flex items-center justify-center gap-2 rounded-lg border px-3 py-2 text-xs font-semibold ${form.data.status_verifikasi === "diterima" ? "border-emerald-600 bg-emerald-50 text-emerald-700" : "bg-white"}`}>
                        <CheckCircle2 size={15} />Terima
                    </button>
                    <button type="button" onClick={() => form.setData("status_verifikasi", "ditolak")} className={`flex items-center justify-center gap-2 rounded-lg border px-3 py-2 text-xs font-semibold ${form.data.status_verifikasi === "ditolak" ? "border-rose-600 bg-rose-50 text-rose-700" : "bg-white"}`}>
                        <XCircle size={15} />Tolak
                    </button>
                </div>
                <textarea
                    value={form.data.catatan}
                    onChange={(event) => form.setData("catatan", event.target.value)}
                    placeholder="Catatan verifikasi"
                    maxLength={1000}
                    className="mt-2 min-h-16 w-full rounded-lg border px-3 py-2 text-sm"
                />
                {form.errors.status_verifikasi && <p className="mt-1 text-xs text-red-600">{form.errors.status_verifikasi}</p>}
                <button type="submit" disabled={form.processing} className="mt-2 w-full rounded-lg bg-[#B5000B] px-3 py-2 text-xs font-semibold text-white disabled:opacity-60">
                    {form.processing ? "Memproses..." : "Simpan verifikasi"}
                </button>
            </form>
        </article>
    );
}
