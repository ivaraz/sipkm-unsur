import { Head, Link, useForm } from "@inertiajs/react";
import { ArrowLeft, CheckCircle2, ClipboardList } from "lucide-react";

const pertanyaan = [
    "Apakah Anda sering merasa sakit kepala?",
    "Apakah nafsu makan Anda buruk?",
    "Apakah tidur Anda tidak nyenyak?",
    "Apakah Anda mudah merasa takut?",
    "Apakah tangan Anda gemetar?",
    "Apakah Anda merasa tegang, gugup, atau cemas?",
    "Apakah pencernaan Anda buruk?",
    "Apakah Anda merasa sulit berpikir jernih?",
    "Apakah Anda merasa tidak bahagia?",
    "Apakah Anda sering menangis?",
    "Apakah Anda sulit menikmati kegiatan sehari-hari?",
    "Apakah Anda merasa sulit mengambil keputusan?",
    "Apakah pekerjaan Anda terasa menyulitkan?",
    "Apakah Anda tidak mampu berperan bermanfaat dalam kehidupan?",
    "Apakah Anda kehilangan minat pada banyak hal?",
    "Apakah Anda merasa tidak berharga?",
    "Apakah Anda pernah berpikir ingin mengakhiri hidup?",
    "Apakah Anda merasa lelah sepanjang waktu?",
    "Apakah Anda memiliki rasa tidak nyaman di perut?",
    "Apakah Anda mudah lelah?",
];

interface Props {
    mahasiswa: { nama: string; nomor_register: string; program_studi: string };
    srq20: {
        tanggal_pengisian: string;
        total_skor: number;
        status_screening: "terindikasi" | "tidak_terindikasi";
        jawaban: ("ya" | "tidak")[];
    } | null;
    dapat_mengisi: boolean;
}

export default function Srq20({ mahasiswa, srq20, dapat_mengisi }: Props) {
    const { data, setData, post, processing, errors } = useForm<{ jawaban: ("ya" | "tidak")[] }>({
        jawaban: srq20?.jawaban ?? (Array(20).fill("tidak") as ("ya" | "tidak")[]),
    });

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        post("/mahasiswa/srq20");
    };

    return (
        <>
            <Head title="Skrining SRQ-20" />
            <div className="min-h-screen bg-[#FCF9F8] text-[#1C1B1B]">
                <header className="flex h-[72px] items-center border-b border-[#E5E5E5] px-5 md:px-10 xl:px-20">
                    <Link href="/mahasiswa/dashboard" className="flex items-center gap-3">
                        <img src="/images/logo-unsur.png" alt="Logo Universitas Suryakancana" className="h-9 w-9 object-contain" />
                        <span className="text-[22px] font-extrabold text-[#B5000B]">SiPKM</span>
                    </Link>
                </header>

                <main className="mx-auto w-full max-w-[1120px] px-5 pb-10 pt-8 md:px-10">
                    <Link href="/mahasiswa/dashboard" className="inline-flex items-center gap-2 text-sm font-semibold text-[#B5000B]">
                        <ArrowLeft size={16} />Dashboard
                    </Link>
                    <h1 className="mt-3 text-[28px] font-extrabold leading-9">Skrining SRQ-20</h1>
                    <p className="mt-1 text-sm text-[#5E3F3B]">Jawab 20 pertanyaan untuk skrining kesehatan jiwa.</p>

                    <section className="mt-6 rounded-xl border border-[#E2D8D6] bg-white p-5">
                        <div className="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <IdentityItem label="Nama" value={mahasiswa.nama} />
                            <IdentityItem label="No. Pendaftaran / NIM" value={mahasiswa.nomor_register} />
                            <IdentityItem label="Program studi" value={mahasiswa.program_studi} />
                        </div>
                    </section>

                    {srq20 ? (
                        <section className="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 p-6">
                            <CheckCircle2 className="text-emerald-700" size={28} />
                            <h2 className="mt-3 text-lg font-bold text-emerald-900">SRQ-20 sudah disimpan</h2>
                            <p className="mt-2 text-sm text-emerald-800">
                                Total skor: <strong>{srq20.total_skor}</strong> — {srq20.status_screening === "terindikasi" ? "Terindikasi" : "Tidak terindikasi"}
                            </p>
                            <p className="mt-1 text-xs text-emerald-800">
                                Hasil ini merupakan instrumen skrining, bukan diagnosis medis.
                            </p>
                        </section>
                    ) : !dapat_mengisi ? (
                        <section className="mt-5 rounded-xl border border-amber-200 bg-amber-50 p-6">
                            <h2 className="font-bold text-amber-900">Pemeriksaan belum tersedia</h2>
                            <p className="mt-1 text-sm text-amber-800">SRQ-20 dapat diisi setelah data pemeriksaan kesehatan tersedia.</p>
                            <Link href="/mahasiswa/riwayat-pemeriksaan" className="mt-4 inline-flex rounded-lg border border-amber-300 bg-white px-4 py-2.5 text-sm font-semibold text-amber-900">
                                Lihat riwayat pemeriksaan
                            </Link>
                        </section>
                    ) : (
                        <form onSubmit={submit} className="mt-5 rounded-xl border border-[#E2D8D6] bg-white p-5">
                            <div className="mb-5 flex items-start gap-3 rounded-lg bg-[#F3E5E3] p-4 text-sm text-[#5E3F3B]">
                                <ClipboardList className="shrink-0 text-[#B5000B]" size={20} />
                                Jawab “Ya” atau “Tidak” sesuai kondisi Anda dalam periode skrining.
                            </div>

                            <div className="space-y-3">
                                {pertanyaan.map((item, index) => (
                                    <fieldset key={item} className="grid grid-cols-1 gap-3 rounded-lg border border-[#E2D8D6] p-4 sm:grid-cols-[1fr_180px] sm:items-center">
                                        <legend className="px-1 text-sm font-semibold">
                                            {index + 1}. {item}
                                        </legend>
                                        <div className="flex gap-2">
                                            {(["ya", "tidak"] as const).map((jawaban) => (
                                                <label key={jawaban} className={`flex flex-1 cursor-pointer items-center justify-center rounded-lg border px-3 py-2 text-sm font-semibold ${data.jawaban[index] === jawaban ? "border-[#B5000B] bg-[#FFF5F5] text-[#B5000B]" : "border-[#E2D8D6]"}`}>
                                                    <input
                                                        type="radio"
                                                        name={`jawaban-${index}`}
                                                        value={jawaban}
                                                        checked={data.jawaban[index] === jawaban}
                                                        onChange={() => setData("jawaban", data.jawaban.map((value, position) => position === index ? jawaban : value))}
                                                        className="sr-only"
                                                    />
                                                    {jawaban === "ya" ? "Ya" : "Tidak"}
                                                </label>
                                            ))}
                                        </div>
                                    </fieldset>
                                ))}
                            </div>

                            {errors.jawaban && <p className="mt-3 text-sm text-red-600">{errors.jawaban}</p>}

                            <div className="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                                <Link href="/mahasiswa/dashboard" className="rounded-lg border border-[#E2D8D6] px-4 py-2.5 text-center text-sm font-semibold text-[#B5000B]">
                                    Batal
                                </Link>
                                <button type="submit" disabled={processing} className="rounded-lg bg-[#B5000B] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60">
                                    {processing ? "Menyimpan..." : "Simpan SRQ-20"}
                                </button>
                            </div>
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
