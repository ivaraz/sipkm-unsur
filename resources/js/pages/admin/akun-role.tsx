import { Head, Link, router, useForm } from "@inertiajs/react";
import { Search, ShieldCheck } from "lucide-react";
import { toast } from "sonner";

interface Account {
    id: number;
    name: string;
    username: string;
    email: string;
    status_akun: "aktif" | "nonaktif";
    roles: string[];
}

interface Props {
    users: { data: Account[]; links: any[] };
    roles: string[];
    filters: { search: string; role: string; status: string };
}

export default function AkunRole({ users, roles, filters }: Props) {
    const filter = useForm({ search: filters.search, role: filters.role, status: filters.status });

    const applyFilters = (event: React.FormEvent) => {
        event.preventDefault();
        router.get("/admin/akun-role", filter.data, { preserveState: true });
    };

    return (
        <>
            <Head title="Pengelolaan Akun dan Role" />
            <div className="min-h-screen bg-slate-50 text-slate-900">
                <header className="border-b bg-white px-5 py-4 md:px-10"><Link href="/admin/akun-role" className="text-xl font-bold text-[#93000A]">SiPKM Admin</Link></header>
                <main className="mx-auto w-full max-w-[1300px] px-5 py-8 md:px-10">
                    <div className="flex items-start gap-3"><ShieldCheck className="mt-1 text-[#B5000B]" size={24} /><div><h1 className="text-2xl font-bold">Pengelolaan Akun dan Role</h1><p className="mt-1 text-sm text-slate-500">Kelola status akun dan hak akses pengguna.</p></div></div>

                    <form onSubmit={applyFilters} className="mt-6 grid grid-cols-1 gap-3 rounded-xl border bg-white p-4 sm:grid-cols-[1fr_180px_180px_auto]">
                        <label className="relative"><Search className="absolute left-3 top-1/2 -translate-y-1/2 text-slate-400" size={17} /><input value={filter.data.search} onChange={(e) => filter.setData("search", e.target.value)} placeholder="Cari nama, username, atau email" className="w-full rounded-lg border px-9 py-2.5 text-sm" /></label>
                        <select value={filter.data.role} onChange={(e) => filter.setData("role", e.target.value)} className="rounded-lg border px-3 py-2.5 text-sm"><option value="">Semua role</option>{roles.map((role) => <option key={role} value={role}>{role}</option>)}</select>
                        <select value={filter.data.status} onChange={(e) => filter.setData("status", e.target.value)} className="rounded-lg border px-3 py-2.5 text-sm"><option value="">Semua status</option><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
                        <button type="submit" className="rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white">Filter</button>
                    </form>

                    <section className="mt-5 space-y-3">{users.data.length ? users.data.map((account) => <AccountRow key={account.id} account={account} roles={roles} />) : <div className="rounded-xl border border-dashed bg-white p-10 text-center text-sm text-slate-500">Tidak ada akun yang cocok.</div>}</section>
                </main>
            </div>
        </>
    );
}

function AccountRow({ account, roles }: { account: Account; roles: string[] }) {
    const form = useForm({
        status_akun: account.status_akun,
        roles: account.roles,
    });

    const toggleRole = (role: string) => {
        form.setData("roles", form.data.roles.includes(role)
            ? form.data.roles.filter((item) => item !== role)
            : [...form.data.roles, role]);
    };

    const submit = (event: React.FormEvent) => {
        event.preventDefault();
        form.patch(`/admin/akun-role/${account.id}`, {
            preserveScroll: true,
            onSuccess: () => toast.success("Status akun dan role berhasil diperbarui."),
        });
    };

    return (
        <form onSubmit={submit} className="grid grid-cols-1 gap-4 rounded-xl border bg-white p-5 lg:grid-cols-[1fr_180px_1fr_auto] lg:items-center">
            <div><p className="font-semibold">{account.name}</p><p className="mt-1 text-xs text-slate-500">{account.username} · {account.email}</p></div>
            <select value={form.data.status_akun} onChange={(event) => form.setData("status_akun", event.target.value as "aktif" | "nonaktif")} className="rounded-lg border px-3 py-2 text-sm"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
            <div className="flex flex-wrap gap-2">{roles.map((role) => <label key={role} className={`cursor-pointer rounded-full border px-2.5 py-1 text-xs ${form.data.roles.includes(role) ? "border-[#B5000B] bg-red-50 text-[#93000A]" : "text-slate-600"}`}><input type="checkbox" checked={form.data.roles.includes(role)} onChange={() => toggleRole(role)} className="mr-1" />{role}</label>)}</div>
            <div className="text-right"><button type="submit" disabled={form.processing || form.data.roles.length === 0} className="rounded-lg bg-[#B5000B] px-4 py-2 text-sm font-semibold text-white disabled:opacity-60">{form.processing ? "Memproses..." : "Simpan"}</button>{form.errors.roles && <p className="mt-1 text-xs text-red-600">{form.errors.roles}</p>}</div>
        </form>
    );
}
