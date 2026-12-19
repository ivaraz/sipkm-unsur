import { Head, Link } from "@inertiajs/react";
import { CreditCard, LayoutDashboard, Stethoscope, UserCheck, Users } from "lucide-react";

interface Props {
    summary: Record<string, number>;
    registrationStatuses: Record<string, number>;
    paymentStatuses: Record<string, number>;
    recentRegistrations: Array<{
        nama: string;
        nomor_register: string;
        program_studi: string | null;
        tanggal_pendaftaran: string;
        status_pendaftaran: string;
        jadwal: { tanggal: string; lokasi: string } | null;
    }>;
    recentPayments: Array<{
        nama: string;
        nomor_register: string;
        jumlah_pembayaran: string;
        tanggal_pembayaran: string | null;
        status_pembayaran: string;
    }>;
}

export default function AdminDashboard({
    summary,
    registrationStatuses,
    paymentStatuses,
    recentRegistrations,
    recentPayments,
}: Props) {
    const cards = [
        ["Peserta", summary.peserta, Users],
        ["Pembayaran menunggu", summary.pembayaran_menunggu, CreditCard],
        ["Pembayaran tervalidasi", summary.pembayaran_tervalidasi, UserCheck],
        ["Pendaftaran", summary.pendaftaran, LayoutDashboard],
        ["Pemeriksaan", summary.pemeriksaan, Stethoscope],
        ["Akun aktif", summary.akun_aktif, Users],
    ] as const;

    return (
        <>
            <Head title="Dashboard Admin" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10">
                    <Link href="/admin/dashboard" className="text-xl font-bold text-[#93000A]">SiPKM · Admin</Link>
                </header>
                <main className="mx-auto w-full max-w-[1400px] px-5 py-8 md:px-10">
                    <h1 className="text-2xl font-bold">Dashboard Admin / Rektorat</h1>
                    <p className="mt-1 text-sm text-slate-500">Ringkasan operasional pemeriksaan kesehatan mahasiswa.</p>

                    <section className="mt-6 grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
                        {cards.map(([label, value, Icon]) => (
                            <article key={label} className="rounded-xl border bg-white p-4">
                                <Icon size={19} className="text-[#B5000B]" />
                                <p className="mt-3 text-xs text-slate-500">{label}</p>
                                <p className="mt-1 text-2xl font-bold">{value}</p>
                            </article>
                        ))}
                    </section>

                    <section className="mt-5 grid grid-cols-1 gap-5 lg:grid-cols-2">
                        <StatusPanel title="Status pendaftaran" values={registrationStatuses} />
                        <StatusPanel title="Status pembayaran" values={paymentStatuses} />
                    </section>

                    <section className="mt-5 grid grid-cols-1 gap-5 xl:grid-cols-2">
                        <article className="overflow-hidden rounded-xl border bg-white">
                            <div className="flex items-center justify-between border-b px-5 py-4">
                                <h2 className="font-bold">Pendaftaran terbaru</h2>
                                <Link href="/admin/verifikasi-pembayaran" className="text-sm font-semibold text-[#B5000B]">Validasi pembayaran</Link>
                            </div>
                            {recentRegistrations.length ? (
                                <div className="divide-y">
                                    {recentRegistrations.map((registration, index) => (
                                        <div key={index} className="grid grid-cols-1 gap-2 px-5 py-3 text-sm sm:grid-cols-[1fr_160px]">
                                            <div>
                                                <p className="font-semibold">{registration.nama}</p>
                                                <p className="mt-1 text-xs text-slate-500">{registration.nomor_register} · {registration.program_studi ?? "-"}</p>
                                            </div>
                                            <div className="text-xs text-slate-500 sm:text-right">
                                                <p>{registration.status_pendaftaran}</p>
                                                <p className="mt-1">{registration.tanggal_pendaftaran}</p>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="p-5 text-sm text-slate-500">Belum ada pendaftaran.</p>
                            )}
                        </article>

                        <article className="overflow-hidden rounded-xl border bg-white">
                            <div className="flex items-center justify-between border-b px-5 py-4">
                                <h2 className="font-bold">Pembayaran terbaru</h2>
                                <Link href="/admin/verifikasi-pembayaran" className="text-sm font-semibold text-[#B5000B]">Lihat pembayaran</Link>
                            </div>
                            {recentPayments.length ? (
                                <div className="divide-y">
                                    {recentPayments.map((payment, index) => (
                                        <div key={index} className="grid grid-cols-1 gap-2 px-5 py-3 text-sm sm:grid-cols-[1fr_170px]">
                                            <div>
                                                <p className="font-semibold">{payment.nama}</p>
                                                <p className="mt-1 text-xs text-slate-500">{payment.nomor_register}</p>
                                            </div>
                                            <div className="text-xs text-slate-500 sm:text-right">
                                                <p>Rp {Number(payment.jumlah_pembayaran).toLocaleString("id-ID")}</p>
                                                <p className="mt-1">{payment.status_pembayaran}</p>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="p-5 text-sm text-slate-500">Belum ada pembayaran.</p>
                            )}
                        </article>
                    </section>

                    <nav className="mt-5 grid grid-cols-2 gap-3 md:grid-cols-4">
                        <AdminShortcut href="/admin/peserta" label="Peserta" />
                        <AdminShortcut href="/admin/periode-pmb" label="Periode PMB" />
                        <AdminShortcut href="/admin/jadwal-pemeriksaan" label="Jadwal" />
                        <AdminShortcut href="/admin/laporan" label="Laporan" />
                        <AdminShortcut href="/admin/verifikasi-bukti-pemeriksaan" label="Verifikasi bukti" />
                        <AdminShortcut href="/admin/akun-role" label="Akun dan role" />
                        <AdminShortcut href="/admin/import-pmb" label="Import PMB" />
                        <AdminShortcut href="/admin/verifikasi-pembayaran" label="Validasi bayar" />
                    </nav>
                </main>
            </div>
        </>
    );
}

function StatusPanel({ title, values }: { title: string; values: Record<string, number> }) {
    return (
        <article className="rounded-xl border bg-white p-5">
            <h2 className="font-bold">{title}</h2>
            <div className="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
                {Object.entries(values).map(([label, value]) => (
                    <div key={label} className="rounded-lg bg-slate-50 p-3">
                        <p className="text-xs text-slate-500">{label.replaceAll("_", " ")}</p>
                        <p className="mt-1 text-xl font-bold">{value}</p>
                    </div>
                ))}
            </div>
        </article>
    );
}

function AdminShortcut({ href, label }: { href: string; label: string }) {
    return (
        <Link href={href} className="rounded-xl border bg-white px-4 py-3 text-center text-sm font-semibold text-[#93000A] hover:bg-red-50">
            {label}
        </Link>
    );
}
