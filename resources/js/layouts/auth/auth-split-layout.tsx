import { Link } from '@inertiajs/react';
import { home } from '@/routes';
import type { AuthLayoutProps } from '@/types';

export default function AuthSplitLayout({
    children,
    title,
    description,
}: AuthLayoutProps) {
    return (
        <div className="grid min-h-dvh bg-[#FCF9F8] lg:grid-cols-[minmax(320px,42%)_minmax(0,58%)]">
            <aside className="relative hidden overflow-hidden bg-[#93000A] text-white lg:flex lg:flex-col">
                <div className="absolute inset-0 opacity-20">
                    <div className="absolute -left-24 top-24 size-72 rounded-full border-[44px] border-white/20" />
                    <div className="absolute -bottom-20 right-[-70px] size-80 rounded-full border-[54px] border-white/10" />
                </div>
                <Link
                    href={home()}
                    className="relative z-10 flex items-center gap-3 px-12 pt-10"
                >
                    <img
                        src="/assets/logo_unsur.png"
                        alt="Logo Universitas Suryakancana"
                        className="size-11 rounded-xl bg-white object-contain p-0.5 shadow-lg"
                    />
                    <span>
                        <span className="block text-xl font-extrabold tracking-tight">SiPKM</span>
                        <span className="mt-0.5 block text-xs text-white/70">UNSUR Cianjur</span>
                    </span>
                </Link>
                <div className="relative z-10 my-auto px-12 pb-16">
                    <p className="max-w-md text-4xl font-extrabold leading-[1.15]">
                        Sistem Informasi Pemeriksaan Kesehatan Mahasiswa
                    </p>
                    <p className="mt-5 max-w-sm text-sm leading-6 text-white/75">
                        Pendaftaran, pembayaran, pemeriksaan, dan hasil evaluasi kesehatan dalam satu layanan digital.
                    </p>
                </div>
                <p className="relative z-10 px-12 pb-10 text-xs text-white/60">
                    Universitas Suryakancana
                </p>
            </aside>

            <main className="flex min-h-dvh items-center justify-center px-5 py-10 sm:px-10 lg:px-16">
                <div className="w-full max-w-[440px]">
                    <Link
                        href={home()}
                        className="mb-10 flex items-center gap-3 lg:hidden"
                    >
                        <img
                            src="/assets/logo_unsur.png"
                            alt="Logo Universitas Suryakancana"
                            className="size-10 rounded-xl bg-white object-contain p-0.5"
                        />
                        <span className="text-xl font-extrabold text-[#93000A]">SiPKM</span>
                    </Link>
                    <div className="mb-7">
                        <h1 className="text-[32px] leading-10 font-extrabold text-[#1C1B1B]">
                            {title}
                        </h1>
                        {description && (
                            <p className="mt-2 text-sm leading-6 text-[#6F5C58]">
                                {description}
                            </p>
                        )}
                    </div>
                    {children}
                </div>
            </main>
        </div>
    );
}
