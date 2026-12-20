import { Head, Link, useForm } from "@inertiajs/react";
import { Bell, UserRound } from "lucide-react";

interface Mahasiswa {
    nama: string;
    nomor_register: string;
    program_studi: string;
}

interface Props {
    mahasiswa: Mahasiswa;
}

type MetodePemeriksaan = "klinik_unsur" | "klinik_luar";

export default function PendaftaranPemeriksaan({ mahasiswa }: Props) {
    const { data, setData, post, processing, errors } = useForm<{
        metode_pemeriksaan: MetodePemeriksaan;
    }>({
        metode_pemeriksaan: "klinik_unsur",
    });

    const handleSubmit = (e: React.FormEvent) => {
        e.preventDefault();

        post("/mahasiswa/pendaftaran-pemeriksaan");
    };

    return (
        <>
            <Head title="Pendaftaran Pemeriksaan" />

            <div className="min-h-screen bg-[#FCF9F8] text-[#1C1B1B]">
                {/* Header */}
                <header className="h-[72px] border-b border-[#E5E5E5] px-6 md:px-20 flex items-center justify-between">
                    <div className="flex items-center gap-3">
                        <img
                            src="/assets/logo_unsur.png"
                            alt="Logo UNSUR"
                            className="h-9 w-9 object-contain"
                        />

                        <span className="text-[22px] font-extrabold text-[#B5000B]">
                            SiPKM
                        </span>
                    </div>

                    <div className="flex items-center gap-5">
                        <button
                            type="button"
                            aria-label="Notifikasi"
                            className="rounded-full bg-[#EAE7E7] p-2 hover:bg-[#dedada]"
                        >
                            <Bell size={20} />
                        </button>

                        <div className="h-10 w-10 rounded-full border border-[#E5E5E5] p-[2px]">
                            <img
                                src="/images/avatar.png"
                                alt="Avatar"
                                className="h-full w-full rounded-full object-cover"
                            />
                        </div>
                    </div>
                </header>

                {/* Main Content */}
                <main className="mx-auto flex w-full max-w-[1120px] flex-col gap-6 px-5 pb-10 pt-8 md:px-0">
                    {/* Page Heading */}
                    <section className="flex flex-col gap-[6px]">
                        <Link
                            href="/mahasiswa/dashboard"
                            className="text-[13px] font-semibold text-[#B5000B] hover:underline"
                        >
                            ← Dashboard
                        </Link>

                        <h1 className="text-[28px] font-extrabold leading-9">
                            Pendaftaran Pemeriksaan
                        </h1>

                        <p className="text-sm leading-5 text-[#5E3F3B]">
                            Pilih jalur pemeriksaan kesehatan yang akan Anda
                            ikuti.
                        </p>
                    </section>

                    {/* Student Identity */}
                    <section className="rounded-xl border border-[#E2D8D6] bg-white p-[22px]">
                        <div className="grid grid-cols-1 gap-5 sm:grid-cols-3">
                            <IdentityItem
                                label="Nama mahasiswa"
                                value={mahasiswa.nama}
                            />

                            <IdentityItem
                                label="No. Pendaftaran / NIM"
                                value={mahasiswa.nomor_register}
                            />

                            <IdentityItem
                                label="Program studi"
                                value={mahasiswa.program_studi}
                            />
                        </div>
                    </section>

                    {/* Examination Method */}
                    <section className="flex flex-col gap-1">
                        <h2 className="text-xl font-bold text-[#131B2E]">
                            Metode Pemeriksaan
                        </h2>

                        <p className="text-sm leading-5 text-[#5E3F3B]">
                            Pilih satu jalur.
                        </p>
                    </section>

                    <form onSubmit={handleSubmit}>
                        <div className="grid grid-cols-1 gap-5 md:grid-cols-2">
                            {/* Klinik UNSUR */}
                            <MethodCard
                                title="Klinik UNSUR"
                                description="Petugas klinik mencatat hasil pengukuran. Anda tidak perlu menginput hasil atau mengunggah bukti pemeriksaan sendiri."
                                selected={
                                    data.metode_pemeriksaan === "klinik_unsur"
                                }
                                onClick={() =>
                                    setData(
                                        "metode_pemeriksaan",
                                        "klinik_unsur",
                                    )
                                }
                            />

                            {/* Pemeriksaan Mandiri */}
                            <MethodCard
                                title="Pemeriksaan Mandiri"
                                description="Lakukan pemeriksaan di fasilitas kesehatan, lalu input hasil pengukuran dan unggah bukti pemeriksaan."
                                selected={
                                    data.metode_pemeriksaan === "klinik_luar"
                                }
                                onClick={() =>
                                    setData("metode_pemeriksaan", "klinik_luar")
                                }
                            />
                        </div>

                        {errors.metode_pemeriksaan && (
                            <p className="mt-2 text-sm text-red-600">
                                {errors.metode_pemeriksaan}
                            </p>
                        )}

                        {/* Action Buttons */}
                        <div className="mt-6 flex flex-col-reverse justify-end gap-3 sm:flex-row">
                            <Link
                                href="/mahasiswa/dashboard"
                                className="flex items-center justify-center rounded-lg border border-[#E2D8D6] bg-white px-[18px] py-[11px] text-sm font-semibold text-[#B5000B] transition hover:bg-[#FFF5F5]"
                            >
                                Batal
                            </Link>

                            <button
                                type="submit"
                                disabled={processing}
                                className="rounded-lg bg-[#B5000B] px-[18px] py-[11px] text-sm font-semibold text-white transition hover:bg-[#93000A] disabled:cursor-not-allowed disabled:opacity-60"
                            >
                                {processing
                                    ? "Memproses..."
                                    : "Konfirmasi Pendaftaran"}
                            </button>
                        </div>
                    </form>
                </main>
            </div>
        </>
    );
}

function IdentityItem({ label, value }: { label: string; value: string }) {
    return (
        <div className="flex flex-col gap-[2px]">
            <span className="text-xs font-medium leading-4 text-[#5E3F3B]">
                {label}
            </span>

            <span className="text-sm font-semibold leading-5 text-[#1C1B1B]">
                {value}
            </span>
        </div>
    );
}

function MethodCard({
    title,
    description,
    selected,
    onClick,
}: {
    title: string;
    description: string;
    selected: boolean;
    onClick: () => void;
}) {
    return (
        <button
            type="button"
            onClick={onClick}
            aria-pressed={selected}
            className={`flex h-full min-h-[150px] flex-col gap-[10px] rounded-xl border bg-white p-[22px] text-left transition ${
                selected
                    ? "border-[1.5px] border-[#B5000B]"
                    : "border-[#E2D8D6] hover:border-[#B5000B]"
            }`}
        >
            <div className="flex w-full items-center gap-3">
                <span
                    className={`flex h-[18px] w-[18px] shrink-0 items-center justify-center rounded-full border ${
                        selected
                            ? "border-[5px] border-[#B5000B]"
                            : "border-2 border-[#B9AEAC]"
                    }`}
                />

                <span className="text-base font-bold leading-6 text-[#1C1B1B]">
                    {title}
                </span>
            </div>

            <p className="text-sm font-normal leading-5 text-[#5E3F3B]">
                {description}
            </p>
        </button>
    );
}
