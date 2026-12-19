import { Head, Link, useForm } from "@inertiajs/react";
import { ArrowLeft, FileUp, Upload } from "lucide-react";

interface Props {
    mahasiswa: { nama: string; nomor_register: string; program_studi: string };
    pendaftaran: {
        metode_pemeriksaan: "klinik_unsur" | "klinik_luar";
        status_pendaftaran: "menunggu" | "terjadwal" | "selesai" | "dibatalkan";
    } | null;
    bukti: { id: number; nama_file: string; tanggal_upload: string; keterangan: string | null }[];
}

export default function UploadBuktiPemeriksaan({ mahasiswa, pendaftaran, bukti }: Props) {
    const { data, setData, post, processing, errors } = useForm<{
        tanggal_pemeriksaan: string;
        keterangan: string;
        bukti: File | null;
    }>({
        tanggal_pemeriksaan: "",
        keterangan: "",
        bukti: null,
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        post("/mahasiswa/bukti-pemeriksaan/upload");
    };

    const eligible = pendaftaran?.metode_pemeriksaan === "klinik_luar";

    return (
        <>
            <Head title="Upload Bukti Pemeriksaan" />
            <div className="min-h-screen bg-[#FCF9F8] text-[#1C1B1B]">
                <header className="flex h-[72px] items-center border-b border-[#E5E5E5] px-5 md:px-10 xl:px-20">
                    <Link href="/mahasiswa/dashboard" className="flex items-center gap-3">
                        <img src="/images/logo-unsur.png" alt="Logo Universitas Suryakancana" className="h-9 w-9 object-contain" />
                        <span className="text-[22px] font-extrabold text-[#B5000B]">SiPKM</span>
                    </Link>
                </header>

                <main className="mx-auto w-full max-w-[1120px] px-5 pb-10 pt-8 md:px-10">
                    <Link href="/mahasiswa/riwayat-pemeriksaan" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                        <ArrowLeft size={16} />Riwayat Pemeriksaan
                    </Link>
                    <h1 className="mt-3 text-[28px] font-extrabold leading-9">Upload Bukti Pemeriksaan Mandiri</h1>
                    <p className="mt-1 text-sm text-[#5E3F3B]">Unggah bukti pemeriksaan dari klinik luar atau fasilitas mandiri.</p>

                    <section className="mt-6 rounded-xl border border-[#E2D8D6] bg-white p-5">
                        <div className="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <IdentityItem label="Nama" value={mahasiswa.nama} />
                            <IdentityItem label="No. Pendaftaran / NIM" value={mahasiswa.nomor_register} />
                            <IdentityItem label="Program studi" value={mahasiswa.program_studi} />
                        </div>
                    </section>

                    {!eligible ? (
                        <section className="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-6">
                            <h2 className="font-bold text-amber-900">Upload bukti tidak tersedia</h2>
                            <p className="mt-1 text-sm text-amber-800">Fitur ini hanya digunakan untuk metode pemeriksaan mandiri atau klinik luar.</p>
                            <Link href="/mahasiswa/pendaftaran-pemeriksaan" className="mt-4 inline-flex rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white">
                                Lihat pendaftaran
                            </Link>
                        </section>
                    ) : (
                        <form onSubmit={submit} className="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-[1fr_320px]">
                            <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                <div className="grid grid-cols-1 gap-5 sm:grid-cols-2">
                                    <div>
                                        <label className="text-sm font-semibold" htmlFor="tanggal_pemeriksaan">Tanggal pemeriksaan</label>
                                        <input
                                            id="tanggal_pemeriksaan"
                                            type="date"
                                            value={data.tanggal_pemeriksaan}
                                            onChange={(event) => setData("tanggal_pemeriksaan", event.target.value)}
                                            className="mt-2 w-full rounded-lg border border-[#D7C9C7] px-3 py-2.5 outline-none focus:border-[#B5000B]"
                                        />
                                        {errors.tanggal_pemeriksaan && <p className="mt-1 text-sm text-red-600">{errors.tanggal_pemeriksaan}</p>}
                                    </div>
                                    <div>
                                        <label className="text-sm font-semibold" htmlFor="keterangan">Keterangan</label>
                                        <input
                                            id="keterangan"
                                            type="text"
                                            maxLength={255}
                                            value={data.keterangan}
                                            onChange={(event) => setData("keterangan", event.target.value)}
                                            className="mt-2 w-full rounded-lg border border-[#D7C9C7] px-3 py-2.5 outline-none focus:border-[#B5000B]"
                                        />
                                        {errors.keterangan && <p className="mt-1 text-sm text-red-600">{errors.keterangan}</p>}
                                    </div>
                                </div>

                                <div className="mt-5">
                                    <label className="text-sm font-semibold" htmlFor="bukti">File bukti</label>
                                    <label htmlFor="bukti" className="mt-2 flex min-h-36 cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-[#CBBEBC] bg-[#FCF9F8] px-5 text-center">
                                        <FileUp size={26} className="text-[#B5000B]" />
                                        <span className="mt-2 text-sm font-semibold">{data.bukti?.name ?? "Pilih JPG, PNG, atau PDF"}</span>
                                        <span className="mt-1 text-xs text-[#5E3F3B]">Ukuran maksimal 5 MB</span>
                                    </label>
                                    <input
                                        id="bukti"
                                        type="file"
                                        accept=".jpg,.jpeg,.png,.pdf,image/jpeg,image/png,application/pdf"
                                        className="sr-only"
                                        onChange={(event) => setData("bukti", event.target.files?.[0] ?? null)}
                                    />
                                    {errors.bukti && <p className="mt-1 text-sm text-red-600">{errors.bukti}</p>}
                                </div>

                                <div className="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                                    <Link href="/mahasiswa/riwayat-pemeriksaan" className="rounded-lg border border-[#E2D8D6] px-4 py-2.5 text-center text-sm font-semibold text-[#B5000B]">
                                        Batal
                                    </Link>
                                    <button type="submit" disabled={processing} className="inline-flex items-center justify-center gap-2 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                                        <Upload size={16} />
                                        {processing ? "Mengunggah..." : "Unggah bukti"}
                                    </button>
                                </div>
                            </section>

                            <aside className="h-fit rounded-xl border border-[#E2D8D6] bg-white p-5">
                                <h2 className="font-bold">Bukti yang sudah diunggah</h2>
                                {bukti.length ? (
                                    <div className="mt-4 space-y-2">
                                        {bukti.map((item, index) => (
                                            <div key={index} className="rounded-lg border border-[#E2D8D6] p-3">
                                                <p className="text-sm font-semibold">{item.nama_file}</p>
                                                <p className="mt-1 text-xs text-[#5E3F3B]">{item.tanggal_upload}</p>
                                                <a
                                                    href={`/mahasiswa/bukti-pemeriksaan/${item.id}/download`}
                                                    className="mt-2 inline-block text-xs font-semibold text-[#B5000B]"
                                                >
                                                    Unduh
                                                </a>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <p className="mt-3 text-sm text-[#5E3F3B]">Belum ada bukti.</p>
                                )}
                            </aside>
                        </form>
                    )}
                </main>
            </div>
        </>
    );
}

function IdentityItem({ label, value }: { label: string; value: string }) {
    return <div><p className="text-xs font-medium text-[#5E3F3B]">{label}</p><p className="mt-1 text-sm font-semibold">{value}</p></div>;
}
