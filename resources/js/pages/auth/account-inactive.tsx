import { Head, Link } from '@inertiajs/react';
import { LogOut, ShieldAlert } from 'lucide-react';
import { logout } from '@/routes';

export default function AccountInactive() {
    return (
        <>
            <Head title="Akun belum aktif" />
            <main className="flex min-h-screen items-center justify-center bg-[#F7F1EE] px-4 py-10">
                <section className="w-full max-w-lg rounded-2xl border border-[#E8DAD6] bg-white p-8 text-center shadow-sm sm:p-10">
                    <div className="mx-auto flex size-14 items-center justify-center rounded-full bg-amber-50 text-amber-700">
                        <ShieldAlert className="size-7" aria-hidden="true" />
                    </div>
                    <h1 className="mt-5 text-2xl font-bold text-[#3A2E2C]">
                        Akun belum aktif
                    </h1>
                    <p className="mt-3 text-sm leading-6 text-[#6F5C58]">
                        Hubungi admin/rektorat untuk aktivasi akun.
                    </p>
                    <Link
                        href={logout()}
                        method="post"
                        as="button"
                        className="mt-7 inline-flex h-11 items-center justify-center gap-2 rounded-lg bg-[#B5000B] px-5 text-sm font-semibold text-white transition-colors hover:bg-[#93000A] focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#B5000B]"
                        data-test="inactive-account-logout"
                    >
                        <LogOut className="size-4" aria-hidden="true" />
                        Keluar
                    </Link>
                </section>
            </main>
        </>
    );
}
