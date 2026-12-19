import { Head, Link } from "@inertiajs/react";
import { ArrowLeft, CheckCircle2, Clock3, Download, Upload, XCircle } from "lucide-react";

type PaymentStatus = "menunggu" | "tervalidasi" | "ditolak";

interface Payment {
    jumlah_pembayaran: string;
    tanggal_pembayaran: string | null;
    metode_pembayaran: string;
    status_pembayaran: PaymentStatus;
    catatan: string | null;
}

interface Props {
    mahasiswa: {
        nama: string;
        nomor_register: string;
        program_studi: string;
    };
    pembayaran: Payment | null;
}

const statusConfig = {
    menunggu: {
        label: "Menunggu validasi",
        icon: Clock3,
        className: "bg-amber-50 text-amber-700 ring-amber-200",
    },
    tervalidasi: {
        label: "Tervalidasi",
        icon: CheckCircle2,
        className: "bg-emerald-50 text-emerald-700 ring-emerald-200",
    },
    ditolak: {
        label: "Ditolak",
        icon: XCircle,
        className: "bg-rose-50 text-rose-700 ring-rose-200",
    },
};

export default function Pembayaran({ mahasiswa, pembayaran }: Props) {
    const status = pembayaran ? statusConfig[pembayaran.status_pembayaran] : null;

    return (
        <>
            <Head title="Status Pembayaran" />
            <div className="min-h-screen bg-[#FCF9F8] text-[#1C1B1B]">
                <header className="flex h-[72px] items-center justify-between border-b border-[#E5E5E5] px-5 md:px-10 xl:px-20">
                    <Link href="/mahasiswa/dashboard" className="flex items-center gap-3">
                        <img src="/images/logo-unsur.png" alt="Logo Universitas Suryakancana" className="h-9 w-9 object-contain" />
                        <span className="text-[22px] font-extrabold text-[#B5000B]">SiPKM</span>
                    </Link>
                </header>

                <main className="mx-auto flex w-full max-w-[1120px] flex-col gap-6 px-5 pb-10 pt-8 md:px-10">
                    <div>
                        <Link href="/mahasiswa/dashboard" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                            <ArrowLeft size={16} />
                            Dashboard
                        </Link>
                        <h1 className="mt-3 text-[28px] font-extrabold leading-9">Informasi Pembayaran</h1>
                        <p className="mt-1 text-sm text-[#5E3F3B]">Lihat status dan unggah bukti pembayaran pemeriksaan.</p>
                    </div>

                    <section className="rounded-xl border border-[#E2D8D6] bg-white p-5">
                        <div className="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <IdentityItem label="Nama mahasiswa" value={mahasiswa.nama} />
                            <IdentityItem label="No. Pendaftaran / NIM" value={mahasiswa.nomor_register} />
                            <IdentityItem label="Program studi" value={mahasiswa.program_studi} />
                        </div>
                    </section>

                    {pembayaran && status ? (
                        <section className="grid grid-cols-1 gap-5 lg:grid-cols-[1fr_280px]">
                            <div className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                <div className="flex flex-wrap items-start justify-between gap-4">
                                    <div>
                                        <p className="text-sm font-medium text-[#5E3F3B]">Status pembayaran</p>
                                        <div className={`mt-2 inline-flex items-center gap-2 rounded-full px-3 py-1.5 text-sm font-semibold ring-1 ring-inset ${status.className}`}>
                                            <status.icon size={16} />
                                            {status.label}
                                        </div>
                                    </div>
                                    {pembayaran.status_pembayaran !== "tervalidasi" && (
                                        <Link href="/mahasiswa/pembayaran/upload" className="inline-flex items-center gap-2 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#93000A]">
                                            <Upload size={16} />
                                            {pembayaran.status_pembayaran === "ditolak" ? "Unggah ulang" : "Perbarui bukti"}
                                        </Link>
                                    )}
                                </div>

                                <dl className="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-3">
                                    <DataItem label="Jumlah" value={`Rp ${Number(pembayaran.jumlah_pembayaran).toLocaleString("id-ID")}`} />
                                    <DataItem label="Metode" value={pembayaran.metode_pembayaran} />
                                    <DataItem label="Tanggal" value={pembayaran.tanggal_pembayaran ?? "-"} />
                                </dl>

                                {pembayaran.catatan && (
                                    <div className="mt-5 rounded-lg border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">
                                        <p className="font-semibold">Catatan validasi</p>
                                        <p className="mt-1">{pembayaran.catatan}</p>
                                    </div>
                                )}
                            </div>

                            <a href="/mahasiswa/pembayaran/bukti" className="flex min-h-32 items-center justify-center gap-2 rounded-xl border border-[#E2D8D6] bg-white px-5 py-6 text-sm font-semibold text-[#B5000B] hover:bg-[#FFF5F5]">
                                <Download size={18} />
                                Unduh bukti pembayaran
                            </a>
                        </section>
                    ) : (
                        <section className="rounded-xl border border-dashed border-[#D7C9C7] bg-white p-8 text-center">
                            <Clock3 className="mx-auto text-[#B5000B]" size={28} />
                            <h2 className="mt-3 text-lg font-bold">Belum ada data pembayaran</h2>
                            <p className="mt-1 text-sm text-[#5E3F3B]">Unggah bukti pembayaran untuk memulai proses validasi.</p>
                            <Link href="/mahasiswa/pembayaran/upload" className="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white hover:bg-[#93000A]">
                                <Upload size={16} />
                                Unggah bukti pembayaran
                            </Link>
                        </section>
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
            <p className="mt-1 text-sm font-semibold">{value}</p>
        </div>
    );
}

function DataItem({ label, value }: { label: string; value: string }) {
    return (
        <div>
            <dt className="text-xs font-medium text-[#5E3F3B]">{label}</dt>
            <dd className="mt-1 text-sm font-semibold">{value}</dd>
        </div>
    );
}
