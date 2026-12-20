import { Head, Link } from "@inertiajs/react";
import { ArrowLeft, ClipboardCheck, FileText, Stethoscope } from "lucide-react";

interface Props {
    mahasiswa: { nama: string; nomor_register: string; program_studi: string };
    pendaftaran: {
        metode_pemeriksaan: "klinik_unsur" | "klinik_luar";
        status_pendaftaran: "menunggu" | "terjadwal" | "selesai" | "dibatalkan";
        tanggal_pendaftaran: string;
    } | null;
    pemeriksaan: {
        tanggal_pemeriksaan: string;
        tinggi_badan: string;
        berat_badan: string;
        imt: string;
        tekanan_darah: string;
        petugas: string | null;
    } | null;
    verifikasi: { tanggal: string; status: "diterima" | "ditolak"; catatan: string | null; verifikator: string | null }[];
    bukti: { id: number; nama_file: string; tanggal_upload: string; keterangan: string | null }[];
    srq20: { tanggal_pengisian: string; total_skor: number; status_screening: "terindikasi" | "tidak_terindikasi" } | null;
    hasil_spk: { nilai_defuzzifikasi: string; kategori_kondisi: string; tanggal_analisis: string; versi_metode: string } | null;
    evaluasi_dokter: { tanggal_evaluasi: string; kesimpulan: string; catatan: string | null; rekomendasi_tindak_lanjut: string | null } | null;
}

const statusLabel = {
    menunggu: "Menunggu",
    terjadwal: "Terjadwal",
    selesai: "Selesai",
    dibatalkan: "Dibatalkan",
};

export default function RiwayatPemeriksaan(props: Props) {
    const { mahasiswa, pendaftaran, pemeriksaan, verifikasi, bukti, srq20, hasil_spk, evaluasi_dokter } = props;

    return (
        <>
            <Head title="Riwayat Pemeriksaan" />
            <div className="min-h-screen bg-[#FCF9F8] text-[#1C1B1B]">
                <header className="flex h-[72px] items-center border-b border-[#E5E5E5] px-5 md:px-10 xl:px-20">
                    <Link href="/mahasiswa/dashboard" className="flex items-center gap-3">
                        <img src="/assets/logo_unsur.png" alt="Logo Universitas Suryakancana" className="h-9 w-9 object-contain" />
                        <span className="text-[22px] font-extrabold text-[#B5000B]">SiPKM</span>
                    </Link>
                </header>

                <main className="mx-auto w-full max-w-[1120px] px-5 pb-10 pt-8 md:px-10">
                    <Link href="/mahasiswa/dashboard" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                        <ArrowLeft size={16} />Dashboard
                    </Link>
                    <h1 className="mt-3 text-[28px] font-extrabold leading-9">Riwayat Pemeriksaan</h1>
                    <p className="mt-1 text-sm text-[#5E3F3B]">Pantau status dan hasil pemeriksaan kesehatan Anda.</p>

                    <section className="mt-6 rounded-xl border border-[#E2D8D6] bg-white p-5">
                        <div className="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <IdentityItem label="Nama mahasiswa" value={mahasiswa.nama} />
                            <IdentityItem label="No. Pendaftaran / NIM" value={mahasiswa.nomor_register} />
                            <IdentityItem label="Program studi" value={mahasiswa.program_studi} />
                        </div>
                    </section>

                    {!pendaftaran ? (
                        <section className="mt-5 rounded-xl border border-dashed border-[#D7C9C7] bg-white p-8 text-center">
                            <ClipboardCheck className="mx-auto text-[#B5000B]" size={28} />
                            <h2 className="mt-3 text-lg font-bold">Belum ada riwayat pemeriksaan</h2>
                            <p className="mt-1 text-sm text-[#5E3F3B]">Lengkapi pembayaran dan daftar pemeriksaan terlebih dahulu.</p>
                            <Link href="/mahasiswa/pendaftaran-pemeriksaan" className="mt-5 inline-flex rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white">
                                Daftar pemeriksaan
                            </Link>
                        </section>
                    ) : (
                        <div className="mt-5 space-y-5">
                            <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                <div className="flex flex-wrap justify-between gap-3">
                                    <div>
                                        <p className="text-xs font-medium text-[#5E3F3B]">Status pendaftaran</p>
                                        <p className="mt-1 text-lg font-bold">{statusLabel[pendaftaran.status_pendaftaran]}</p>
                                    </div>
                                    <Link href="/mahasiswa/jadwal-pemeriksaan" className="rounded-lg border border-[#E2D8D6] px-4 py-2.5 text-sm font-semibold text-[#B5000B]">
                                        Lihat jadwal
                                    </Link>
                                </div>
                            </section>

                            {pemeriksaan ? (
                                <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                    <h2 className="flex items-center gap-2 text-lg font-bold"><Stethoscope size={20} className="text-[#B5000B]" />Hasil pemeriksaan fisik</h2>
                                    <dl className="mt-5 grid grid-cols-2 gap-5 md:grid-cols-4">
                                        <DataItem label="Tanggal" value={pemeriksaan.tanggal_pemeriksaan} />
                                        <DataItem label="Tinggi badan" value={`${pemeriksaan.tinggi_badan} cm`} />
                                        <DataItem label="Berat badan" value={`${pemeriksaan.berat_badan} kg`} />
                                        <DataItem label="BMI / IMT" value={pemeriksaan.imt} />
                                        <DataItem label="Tekanan darah" value={pemeriksaan.tekanan_darah} />
                                        <DataItem label="Petugas" value={pemeriksaan.petugas ?? "-"} />
                                    </dl>
                                </section>
                            ) : (
                                <section className="rounded-xl border border-dashed border-[#D7C9C7] bg-white p-6 text-center text-sm text-[#5E3F3B]">
                                    Hasil pemeriksaan fisik belum tersedia.
                                </section>
                            )}

                            <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                <h2 className="text-lg font-bold">Riwayat verifikasi</h2>
                                {verifikasi.length ? (
                                    <div className="mt-4 space-y-3">
                                        {verifikasi.map((item, index) => (
                                            <article key={index} className="rounded-lg border border-[#E2D8D6] p-4">
                                                <div className="flex flex-wrap justify-between gap-2">
                                                    <span className={`rounded-full px-2.5 py-1 text-xs font-semibold ${item.status === "diterima" ? "bg-emerald-50 text-emerald-700" : "bg-rose-50 text-rose-700"}`}>
                                                        {item.status === "diterima" ? "Diterima" : "Ditolak"}
                                                    </span>
                                                    <span className="text-xs text-[#5E3F3B]">{item.tanggal}</span>
                                                </div>
                                                {item.catatan && <p className="mt-2 text-sm">{item.catatan}</p>}
                                                {item.verifikator && <p className="mt-1 text-xs text-[#5E3F3B]">oleh {item.verifikator}</p>}
                                            </article>
                                        ))}
                                    </div>
                                ) : <p className="mt-3 text-sm text-[#5E3F3B]">Belum ada riwayat verifikasi.</p>}
                            </section>

                            {bukti.length > 0 && (
                                <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                    <h2 className="flex items-center gap-2 text-lg font-bold"><FileText size={20} className="text-[#B5000B]" />Bukti pemeriksaan</h2>
                                    <div className="mt-4 space-y-2">
                                        {bukti.map((item, index) => (
                                            <div key={index} className="rounded-lg border border-[#E2D8D6] p-4">
                                                <p className="text-sm font-semibold">{item.nama_file}</p>
                                                <p className="mt-1 text-xs text-[#5E3F3B]">{item.tanggal_upload}{item.keterangan ? ` — ${item.keterangan}` : ""}</p>
                                                <a href={`/mahasiswa/bukti-pemeriksaan/${item.id}/download`} className="mt-2 inline-block text-xs font-semibold text-[#B5000B]">
                                                    Unduh bukti
                                                </a>
                                            </div>
                                        ))}
                                    </div>
                                </section>
                            )}

                            {srq20 && (
                                <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                    <h2 className="text-lg font-bold">Hasil skrining SRQ-20</h2>
                                    <p className="mt-3 text-sm">Skor: <strong>{srq20.total_skor}</strong> — {srq20.status_screening === "terindikasi" ? "Terindikasi" : "Tidak terindikasi"}</p>
                                    <p className="mt-1 text-xs text-[#5E3F3B]">Instrumen skrining, bukan diagnosis medis.</p>
                                </section>
                            )}

                            <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                <h2 className="text-lg font-bold">Hasil SPK</h2>
                                {hasil_spk ? (
                                    <dl className="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-3">
                                        <DataItem label="Kategori" value={hasil_spk.kategori_kondisi} />
                                        <DataItem label="Nilai defuzzifikasi" value={hasil_spk.nilai_defuzzifikasi} />
                                        <DataItem label="Metode" value={hasil_spk.versi_metode} />
                                    </dl>
                                ) : (
                                    <p className="mt-3 text-sm leading-6 text-[#5E3F3B]">
                                        Hasil SPK akan tersedia setelah data pemeriksaan fisik dan SRQ-20 lengkap serta berada dalam rentang parameter.
                                    </p>
                                )}
                                {hasil_spk && <p className="mt-3 text-xs text-[#5E3F3B]">Hasil pengolahan sistem, bukan pengganti evaluasi atau diagnosis dokter.</p>}
                            </section>

                            {evaluasi_dokter && (
                                <section className="rounded-xl border border-[#E2D8D6] bg-white p-6">
                                    <h2 className="text-lg font-bold">Evaluasi dokter</h2>
                                    <p className="mt-3 font-semibold">{evaluasi_dokter.kesimpulan}</p>
                                    {evaluasi_dokter.catatan && <p className="mt-2 text-sm">{evaluasi_dokter.catatan}</p>}
                                    {evaluasi_dokter.rekomendasi_tindak_lanjut && <p className="mt-2 text-sm"><strong>Tindak lanjut:</strong> {evaluasi_dokter.rekomendasi_tindak_lanjut}</p>}
                                </section>
                            )}
                        </div>
                    )}
                </main>
            </div>
        </>
    );
}

function IdentityItem({ label, value }: { label: string; value: string }) {
    return <div><p className="text-xs font-medium text-[#5E3F3B]">{label}</p><p className="mt-1 text-sm font-semibold">{value}</p></div>;
}

function DataItem({ label, value }: { label: string; value: string }) {
    return <div><dt className="text-xs font-medium text-[#5E3F3B]">{label}</dt><dd className="mt-1 text-sm font-semibold">{value}</dd></div>;
}
