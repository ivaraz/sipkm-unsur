import { Head, Link } from "@inertiajs/react";
import { ArrowLeft, CalendarDays, Clock3, MapPin } from "lucide-react";

interface Props {
    mahasiswa: {
        nama: string;
        nomor_register: string;
        program_studi: string;
    };
    pendaftaran: {
        metode_pemeriksaan: "klinik_unsur" | "klinik_luar";
        status_pendaftaran: "menunggu" | "terjadwal" | "selesai" | "dibatalkan";
        tanggal_pendaftaran: string;
    } | null;
    pembayaran_tervalidasi: boolean;
    jadwal: {
        tanggal: string;
        jam: string;
        lokasi: string;
    }[];
}

const statusLabel = {
    menunggu: "Menunggu jadwal",
    terjadwal: "Sudah terjadwal",
    selesai: "Selesai",
    dibatalkan: "Dibatalkan",
};

export default function JadwalPemeriksaan({ mahasiswa, pendaftaran, pembayaran_tervalidasi, jadwal }: Props) {
    return (
        <>
            <Head title="Informasi Jadwal Pemeriksaan" />
            <div className="min-h-screen bg-[#FCF9F8] text-[#1C1B1B]">
                <header className="flex h-[72px] items-center border-b border-[#E5E5E5] px-5 md:px-10 xl:px-20">
                    <Link href="/mahasiswa/dashboard" className="flex items-center gap-3">
                        <img src="/images/logo-unsur.png" alt="Logo Universitas Suryakancana" className="h-9 w-9 object-contain" />
                        <span className="text-[22px] font-extrabold text-[#B5000B]">SiPKM</span>
                    </Link>
                </header>

                <main className="mx-auto w-full max-w-[1120px] px-5 pb-10 pt-8 md:px-10">
                    <Link href="/mahasiswa/dashboard" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                        <ArrowLeft size={16} />
                        Dashboard
                    </Link>
                    <h1 className="mt-3 text-[28px] font-extrabold leading-9">Jadwal Pemeriksaan</h1>
                    <p className="mt-1 text-sm text-[#5E3F3B]">Informasi jadwal pemeriksaan kesehatan Anda.</p>

                    <section className="mt-6 rounded-xl border border-[#E2D8D6] bg-white p-5">
                        <div className="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <IdentityItem label="Nama mahasiswa" value={mahasiswa.nama} />
                            <IdentityItem label="No. Pendaftaran / NIM" value={mahasiswa.nomor_register} />
                            <IdentityItem label="Program studi" value={mahasiswa.program_studi} />
                        </div>
                    </section>

                    {!pembayaran_tervalidasi ? (
                        <section className="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-6">
                            <h2 className="font-bold text-amber-900">Pembayaran belum tervalidasi</h2>
                            <p className="mt-1 text-sm text-amber-800">Jadwal dapat diproses setelah admin memvalidasi pembayaran Anda.</p>
                            <Link href="/mahasiswa/pembayaran" className="mt-4 inline-flex rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white">
                                Lihat pembayaran
                            </Link>
                        </section>
                    ) : !pendaftaran ? (
                        <section className="mt-5 rounded-xl border border-dashed border-[#D7C9C7] bg-white p-8 text-center">
                            <CalendarDays className="mx-auto text-[#B5000B]" size={28} />
                            <h2 className="mt-3 text-lg font-bold">Belum ada pendaftaran pemeriksaan</h2>
                            <p className="mt-1 text-sm text-[#5E3F3B]">Daftarkan metode pemeriksaan setelah pembayaran tervalidasi.</p>
                            <Link href="/mahasiswa/pendaftaran-pemeriksaan" className="mt-5 inline-flex rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white">
                                Daftar pemeriksaan
                            </Link>
                        </section>
                    ) : (
                        <section className="mt-5 rounded-xl border border-[#E2D8D6] bg-white p-6">
                            <div className="flex flex-wrap items-start justify-between gap-4">
                                <div>
                                    <p className="text-xs font-medium text-[#5E3F3B]">Status pendaftaran</p>
                                    <p className="mt-1 text-lg font-bold">{statusLabel[pendaftaran.status_pendaftaran]}</p>
                                </div>
                                <span className="rounded-full bg-[#F3E5E3] px-3 py-1.5 text-xs font-semibold text-[#93000A]">
                                    {pendaftaran.metode_pemeriksaan === "klinik_unsur" ? "Klinik UNSUR" : "Pemeriksaan mandiri"}
                                </span>
                            </div>

                            {pendaftaran.metode_pemeriksaan === "klinik_luar" ? (
                                <div className="mt-6 rounded-lg border border-blue-200 bg-blue-50 p-5 text-sm text-blue-900">
                                    Jalur pemeriksaan mandiri tidak menggunakan jadwal Klinik UNSUR. Unggah bukti pemeriksaan pada halaman riwayat pemeriksaan setelah pemeriksaan dilakukan.
                                </div>
                            ) : jadwal.length > 0 ? (
                                <div className="mt-6 space-y-3">
                                    {jadwal.map((item, index) => (
                                        <article key={`${item.tanggal}-${item.jam}-${index}`} className="grid grid-cols-1 gap-4 rounded-xl border border-[#E2D8D6] p-5 sm:grid-cols-3">
                                            <DataItem icon={<CalendarDays size={17} />} label="Tanggal" value={item.tanggal} />
                                            <DataItem icon={<Clock3 size={17} />} label="Waktu" value={item.jam} />
                                            <DataItem icon={<MapPin size={17} />} label="Lokasi" value={item.lokasi} />
                                        </article>
                                    ))}
                                </div>
                            ) : (
                                <div className="mt-6 rounded-lg border border-dashed border-[#D7C9C7] p-8 text-center text-sm text-[#5E3F3B]">
                                    Jadwal belum ditetapkan oleh admin.
                                </div>
                            )}
                        </section>
                    )}
                </main>
            </div>
        </>
    );
}

function IdentityItem({ label, value }: { label: string; value: string }) {
    return <div><p className="text-xs font-medium text-[#5E3F3B]">{label}</p><p className="mt-1 text-sm font-semibold">{value}</p></div>;
}

function DataItem({ icon, label, value }: { icon: React.ReactNode; label: string; value: string }) {
    return <div><p className="flex items-center gap-2 text-xs font-medium text-[#5E3F3B]">{icon}{label}</p><p className="mt-1 text-sm font-semibold">{value}</p></div>;
}
