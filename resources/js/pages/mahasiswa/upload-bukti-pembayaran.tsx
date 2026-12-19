import { Head, Link, useForm } from "@inertiajs/react";
import { ArrowLeft, CheckCircle2, FileUp, Upload } from "lucide-react";

interface Props {
    mahasiswa: {
        nama: string;
        nomor_register: string;
        program_studi: string;
    };
    pembayaran: {
        jumlah_pembayaran: string;
        metode_pembayaran: string;
        status_pembayaran: "menunggu" | "tervalidasi" | "ditolak";
        catatan: string | null;
    } | null;
}

export default function UploadBuktiPembayaran({ mahasiswa, pembayaran }: Props) {
    const { data, setData, post, processing, errors } = useForm<{
        jumlah_pembayaran: string;
        metode_pembayaran: string;
        bukti_pembayaran: File | null;
    }>({
        jumlah_pembayaran: pembayaran?.jumlah_pembayaran ?? "",
        metode_pembayaran: pembayaran?.metode_pembayaran ?? "",
        bukti_pembayaran: null,
    });

    const validated = pembayaran?.status_pembayaran === "tervalidasi";

    const handleSubmit = (event: React.FormEvent) => {
        event.preventDefault();
        post("/mahasiswa/pembayaran/upload");
    };

    return (
        <>
            <Head title="Upload Bukti Pembayaran" />
            <div className="min-h-screen bg-[#FCF9F8] text-[#1C1B1B]">
                <header className="flex h-[72px] items-center border-b border-[#E5E5E5] px-5 md:px-10 xl:px-20">
                    <Link href="/mahasiswa/dashboard" className="flex items-center gap-3">
                        <img src="/images/logo-unsur.png" alt="Logo Universitas Suryakancana" className="h-9 w-9 object-contain" />
                        <span className="text-[22px] font-extrabold text-[#B5000B]">SiPKM</span>
                    </Link>
                </header>

                <main className="mx-auto w-full max-w-[1120px] px-5 pb-10 pt-8 md:px-10">
                    <Link href="/mahasiswa/pembayaran" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                        <ArrowLeft size={16} />
                        Status Pembayaran
                    </Link>
                    <h1 className="mt-3 text-[28px] font-extrabold leading-9">Upload Bukti Pembayaran</h1>
                    <p className="mt-1 text-sm text-[#5E3F3B]">Lampirkan bukti transfer atau pembayaran yang masih berlaku.</p>

                    {validated ? (
                        <section className="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 p-8 text-center">
                            <CheckCircle2 className="mx-auto text-emerald-700" size={30} />
                            <h2 className="mt-3 text-lg font-bold text-emerald-900">Pembayaran sudah tervalidasi</h2>
                            <p className="mt-1 text-sm text-emerald-800">Bukti pembayaran tidak dapat diubah.</p>
                            <Link href="/mahasiswa/pembayaran" className="mt-5 inline-flex rounded-lg border border-emerald-300 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-800">
                                Lihat status pembayaran
                            </Link>
                        </section>
                    ) : (
                        <form onSubmit={handleSubmit} className="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-[1fr_320px]">
                            <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <div>
                                        <label className="text-sm font-semibold" htmlFor="jumlah_pembayaran">Jumlah pembayaran</label>
                                        <input
                                            id="jumlah_pembayaran"
                                            type="number"
                                            min="0.01"
                                            step="0.01"
                                            value={data.jumlah_pembayaran}
                                            onChange={(event) => setData("jumlah_pembayaran", event.target.value)}
                                            className="mt-2 w-full rounded-lg border border-[#D7C9C7] px-3 py-2.5 outline-none focus:border-[#B5000B]"
                                        />
                                        {errors.jumlah_pembayaran && <p className="mt-1 text-sm text-red-600">{errors.jumlah_pembayaran}</p>}
                                    </div>
                                    <div>
                                        <label className="text-sm font-semibold" htmlFor="metode_pembayaran">Metode pembayaran</label>
                                        <input
                                            id="metode_pembayaran"
                                            type="text"
                                            maxLength={50}
                                            value={data.metode_pembayaran}
                                            onChange={(event) => setData("metode_pembayaran", event.target.value)}
                                            placeholder="Contoh: Transfer bank"
                                            className="mt-2 w-full rounded-lg border border-[#D7C9C7] px-3 py-2.5 outline-none focus:border-[#B5000B]"
                                        />
                                        {errors.metode_pembayaran && <p className="mt-1 text-sm text-red-600">{errors.metode_pembayaran}</p>}
                                    </div>
                                </div>

                                {pembayaran?.catatan && (
                                    <div className="mt-5 rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900">
                                        <p className="font-semibold">Alasan penolakan</p>
                                        <p className="mt-1">{pembayaran.catatan}</p>
                                    </div>
                                )}

                                <div className="mt-5">
                                    <label className="text-sm font-semibold" htmlFor="bukti_pembayaran">Bukti pembayaran</label>
                                    <label htmlFor="bukti_pembayaran" className="mt-2 flex min-h-36 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-[#CBBEBC] bg-[#FCF9F8] px-5 text-center">
                                        <FileUp size={26} className="text-[#B5000B]" />
                                        <span className="mt-2 text-sm font-semibold">
                                            {data.bukti_pembayaran?.name ?? "Pilih file JPG, PNG, atau PDF"}
                                        </span>
                                        <span className="mt-1 text-xs text-[#5E3F3B]">Ukuran maksimal 5 MB</span>
                                    </label>
                                    <input
                                        id="bukti_pembayaran"
                                        type="file"
                                        accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                        className="sr-only"
                                        onChange={(event) => setData("bukti_pembayaran", event.target.files?.[0] ?? null)}
                                    />
                                    {errors.bukti_pembayaran && <p className="mt-1 text-sm text-red-600">{errors.bukti_pembayaran}</p>}
                                </div>

                                <div className="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                                    <Link href="/mahasiswa/pembayaran" className="rounded-lg border border-[#E2D8D6] px-4 py-2.5 text-center text-sm font-semibold text-[#B5000B]">
                                        Batal
                                    </Link>
                                    <button type="submit" disabled={processing} className="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                                        <Upload size={16} />
                                        {processing ? "Mengunggah..." : "Unggah bukti"}
                                    </button>
                                </div>
                            </section>

                            <aside className="h-fit rounded-xl border border-[#E2D8D6] bg-white p-5">
                                <h2 className="font-bold">Data mahasiswa</h2>
                                <div className="mt-4 space-y-3 text-sm">
                                    <IdentityItem label="Nama" value={mahasiswa.nama} />
                                    <IdentityItem label="No. Pendaftaran" value={mahasiswa.nomor_register} />
                                    <IdentityItem label="Program studi" value={mahasiswa.program_studi} />
                                </div>
                            </aside>
                        </form>
                    )}
                </main>
            </div>
        </>
    );
}

function IdentityItem({ label, value }: { label: string; value: string }) {
    return (
        <div>
            <p className="text-xs font-medium text-[#5E3F3B]">{label}</p>
            <p className="mt-1 font-semibold">{value}</p>
        </div>
    );
}
