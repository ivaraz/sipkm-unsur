import { Head, Link } from "@inertiajs/react";
import {
    Bell,
    ClipboardList,
    CreditCard,
    FileCheck2,
    UserRound,
    ArrowUpRight,
} from "lucide-react";

type Status = "belum" | "menunggu" | "terverifikasi" | "ditolak" | "selesai";

interface Mahasiswa {
    nama: string;
    nomor_register: string;
    program_studi: string;
}

interface DashboardProps {
    mahasiswa: Mahasiswa;
    statusPemeriksaan: Status;
    statusPembayaran: Status;
    statusSrq20: Status;
    informasiTerbaru: {
        judul: string;
        deskripsi: string;
    }[];
}

const statusLabel: Record<Status, string> = {
    belum: "Belum terdaftar",
    menunggu: "Menunggu verifikasi",
    terverifikasi: "Terverifikasi",
    ditolak: "Ditolak",
    selesai: "Selesai",
};

function StatusCard({
    title,
    status,
    description,
    buttonText,
    href,
    icon: Icon,
    primary = false,
}: {
    title: string;
    status: Status;
    description: string;
    buttonText: string;
    href: string;
    icon: typeof ClipboardList;
    primary?: boolean;
}) {
    const statusColor: Record<Status, string> = {
        belum: "text-amber-700 bg-amber-50",
        menunggu: "text-amber-700 bg-amber-50",
        terverifikasi: "text-emerald-700 bg-emerald-50",
        ditolak: "text-red-700 bg-red-50",
        selesai: "text-emerald-700 bg-emerald-50",
    };

    return (
        <article className="flex min-h-[182px] flex-col rounded-xl border border-[#E2D8D6] bg-white p-[22px]">
            <div className="flex items-center justify-between">
                <p className="text-xs font-semibold text-[#5E3F3B]">{title}</p>
                <Icon size={19} className="text-[#B5000B]" />
            </div>

            <p className="mt-3 text-lg font-bold leading-[26px] text-[#1C1B1B]">
                {statusLabel[status]}
            </p>

            <p className="mt-2 flex-1 text-sm leading-5 text-[#5E3F3B]">
                {description}
            </p>

            <Link
                href={href}
                className={`mt-4 inline-flex w-fit items-center justify-center gap-2 rounded-lg px-[18px] py-[11px] text-sm font-semibold transition ${
                    primary
                        ? "bg-[#B5000B] text-white hover:bg-[#93000A]"
                        : "border border-[#E2D8D6] bg-white text-[#B5000B] hover:bg-[#FCF3F2]"
                }`}
            >
                {buttonText}
                <ArrowUpRight size={15} />
            </Link>
        </article>
    );
}

export default function Dashboard({
    mahasiswa,
    statusPemeriksaan,
    statusPembayaran,
    statusSrq20,
    informasiTerbaru,
}: DashboardProps) {
    return (
        <>
            <Head title="Dashboard Mahasiswa" />

            <div className="min-h-screen bg-[#FCF9F8] text-[#1C1B1B]">
                {/* Header */}
                <header className="flex h-[72px] items-center justify-between border-b border-[#E5E5E5] px-5 md:px-10 xl:px-20">
                    <Link
                        href="/mahasiswa/dashboard"
                        className="flex items-center gap-3"
                    >
                        <img
                            src="/images/logo-unsur.png"
                            alt="Logo Universitas Suryakancana"
                            className="h-9 w-9 object-contain"
                        />
                        <span className="text-[22px] font-extrabold text-[#B5000B]">
                            SiPKM
                        </span>
                    </Link>

                    <div className="flex items-center gap-5">
                        <button
                            type="button"
                            aria-label="Notifikasi"
                            className="rounded-full bg-[#EAE7E7] p-2 transition hover:bg-[#DDD7D7]"
                        >
                            <Bell size={20} />
                        </button>

                        <div className="flex h-10 w-10 items-center justify-center overflow-hidden rounded-full border border-[#E5E5E5] bg-[#F3E5E3]">
                            <UserRound size={21} className="text-[#93000A]" />
                        </div>
                    </div>
                </header>

                {/* Main */}
                <main className="mx-auto flex w-full max-w-[1440px] flex-col gap-6 px-5 pb-10 pt-8 md:px-10 xl:px-40">
                    {/* Page title */}
                    <section>
                        <h1 className="text-[28px] font-extrabold leading-9">
                            Dashboard Mahasiswa
                        </h1>
                        <p className="mt-1 text-sm leading-5 text-[#5E3F3B]">
                            Pantau pemeriksaan kesehatan, pembayaran, dan
                            informasi terbaru.
                        </p>
                    </section>

                    {/* Student summary */}
                    <section className="rounded-2xl bg-[#93000A] p-6">
                        <h2 className="text-2xl font-bold leading-8 text-white">
                            Halo, {mahasiswa.nama}
                        </h2>
                        <p className="mt-1 text-sm leading-5 text-[#FFE7E4]">
                            No. Pendaftaran / NIM {mahasiswa.nomor_register}
                            {" · "}
                            {mahasiswa.program_studi}
                        </p>
                    </section>

                    {/* Status summary */}
                    <section className="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                        <StatusCard
                            title="Pemeriksaan"
                            status={statusPemeriksaan}
                            description="Pilih jalur pemeriksaan untuk memulai."
                            buttonText="Lihat Pemeriksaan"
                            href="/mahasiswa/riwayat-pemeriksaan"
                            icon={ClipboardList}
                            primary
                        />

                        <StatusCard
                            title="Pembayaran"
                            status={statusPembayaran}
                            description="Lihat informasi biaya dan pembayaran."
                            buttonText="Lihat Pembayaran"
                            href="/mahasiswa/pembayaran"
                            icon={CreditCard}
                        />

                        <StatusCard
                            title="Skrining SRQ-20"
                            status={statusSrq20}
                            description="Isi kuesioner skrining singkat."
                            buttonText="Mulai Tes SRQ-20"
                            href="/mahasiswa/srq20"
                            icon={FileCheck2}
                        />
                    </section>

                    {/* Latest information and shortcuts */}
                    <section className="grid grid-cols-1 gap-5 xl:grid-cols-2">
                        <div className="min-h-[130px] rounded-xl border border-[#E2D8D6] bg-white p-[22px]">
                            <h2 className="text-xl font-bold leading-7 text-[#131B2E]">
                                Informasi Terbaru
                            </h2>

                            <div className="mt-3 space-y-3">
                                {informasiTerbaru.length > 0 ? (
                                    informasiTerbaru.map((info, index) => (
                                        <div key={index}>
                                            <p className="text-sm font-semibold text-[#1C1B1B]">
                                                {info.judul}
                                            </p>
                                            <p className="mt-1 text-[13px] leading-5 text-[#5E3F3B]">
                                                {info.deskripsi}
                                            </p>
                                        </div>
                                    ))
                                ) : (
                                    <div>
                                        <p className="text-sm font-semibold text-[#1C1B1B]">
                                            Pilih jalur pemeriksaan
                                        </p>
                                        <p className="mt-1 text-[13px] leading-5 text-[#5E3F3B]">
                                            Pemeriksaan dapat dilakukan di
                                            Klinik UNSUR atau secara mandiri.
                                        </p>
                                    </div>
                                )}
                            </div>
                        </div>

                        <div className="min-h-[130px] rounded-xl border border-[#E2D8D6] bg-white p-[22px]">
                            <h2 className="text-xl font-bold leading-7 text-[#131B2E]">
                                Akses Cepat
                            </h2>

                            <div className="mt-3 flex flex-wrap gap-2">
                                <Link
                                    href="/mahasiswa/jadwal-pemeriksaan"
                                    className="inline-flex items-center justify-center rounded-lg border border-[#E2D8D6] px-[18px] py-[11px] text-sm font-semibold text-[#B5000B] transition hover:bg-[#FCF3F2]"
                                >
                                    Jadwal Pemeriksaan
                                </Link>

                                <Link
                                    href="/mahasiswa/riwayat-pemeriksaan"
                                    className="inline-flex items-center justify-center rounded-lg border border-[#E2D8D6] px-[18px] py-[11px] text-sm font-semibold text-[#B5000B] transition hover:bg-[#FCF3F2]"
                                >
                                    Status Pemeriksaan
                                </Link>
                            </div>
                        </div>
                    </section>

                    <footer className="pt-2 text-center text-xs text-[#8B7773]">
                        SiPKM — Sistem Informasi Pemeriksaan Kesehatan Mahasiswa
                        Universitas Suryakancana
                    </footer>
                </main>
            </div>
        </>
    );
}
