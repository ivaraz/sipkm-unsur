import { Link, usePage } from '@inertiajs/react';
import {
    Activity,
    CalendarDays,
    ClipboardCheck,
    ClipboardList,
    CreditCard,
    FileCheck2,
    FileSpreadsheet,
    LayoutGrid,
    Settings2,
    Stethoscope,
    Upload,
    Users,
    UserRoundCog,
} from 'lucide-react';
import AppLogo from '@/components/app-logo';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { dashboard } from '@/routes';
import { edit as editProfile } from '@/routes/profile';
import type { NavItem } from '@/types';

const dashboardItem: NavItem = {
    title: 'Dashboard',
    href: dashboard(),
    icon: LayoutGrid,
};

const dashboardFor = (href: string): NavItem => ({
    ...dashboardItem,
    href,
});

const roleNavItems: Record<string, NavItem[]> = {
    admin: [
        dashboardFor('/admin/dashboard'),
        { title: 'Peserta', href: '/admin/peserta', icon: Users },
        { title: 'Import PMB', href: '/admin/import-pmb', icon: Upload },
        {
            title: 'Validasi pembayaran',
            href: '/admin/verifikasi-pembayaran',
            icon: CreditCard,
        },
        {
            title: 'Periode PMB',
            href: '/admin/periode-pmb',
            icon: CalendarDays,
        },
        {
            title: 'Jadwal pemeriksaan',
            href: '/admin/jadwal-pemeriksaan',
            icon: CalendarDays,
        },
        {
            title: 'Data pemeriksaan',
            href: '/admin/pemeriksaan-kesehatan',
            icon: Stethoscope,
        },
        {
            title: 'Verifikasi bukti',
            href: '/admin/verifikasi-bukti-pemeriksaan',
            icon: ClipboardCheck,
        },
        {
            title: 'Akun dan role',
            href: '/admin/akun-role',
            icon: UserRoundCog,
        },
        { title: 'Laporan', href: '/admin/laporan', icon: FileSpreadsheet },
    ],
    mahasiswa: [
        dashboardFor('/mahasiswa/dashboard'),
        {
            title: 'Pendaftaran pemeriksaan',
            href: '/mahasiswa/pendaftaran-pemeriksaan',
            icon: ClipboardList,
        },
        { title: 'Pembayaran', href: '/mahasiswa/pembayaran', icon: CreditCard },
        {
            title: 'Jadwal pemeriksaan',
            href: '/mahasiswa/jadwal-pemeriksaan',
            icon: CalendarDays,
        },
        { title: 'Skrining SRQ-20', href: '/mahasiswa/srq20', icon: FileCheck2 },
        {
            title: 'Riwayat pemeriksaan',
            href: '/mahasiswa/riwayat-pemeriksaan',
            icon: Activity,
        },
        {
            title: 'Unggah bukti pemeriksaan',
            href: '/mahasiswa/bukti-pemeriksaan/upload',
            icon: Upload,
        },
    ],
    petugas_ksr: [
        dashboardFor('/petugas-ksr/dashboard'),
        {
            title: 'Daftar pemeriksaan',
            href: '/petugas-ksr/pemeriksaan',
            icon: ClipboardList,
        },
    ],
    dokter: [
        dashboardFor('/dokter/dashboard'),
        {
            title: 'Pemeriksaan',
            href: '/dokter/pemeriksaan',
            icon: Stethoscope,
        },
    ],
    fakultas: [
        dashboardFor('/fakultas/dashboard'),
        { title: 'Laporan fakultas', href: '/fakultas/laporan', icon: FileSpreadsheet },
    ],
    prodi: [
        dashboardFor('/prodi/dashboard'),
        { title: 'Laporan program studi', href: '/prodi/laporan', icon: FileSpreadsheet },
    ],
};

export function AppSidebar() {
    const { auth } = usePage().props;
    const items = auth.roles.flatMap((role) => roleNavItems[role] ?? []);
    const uniqueItems = [
        ...(items.length > 0 ? items : [dashboardItem]),
        { title: 'Pengaturan akun', href: editProfile(), icon: Settings2 },
    ];

    return (
        <Sidebar collapsible="icon" variant="sidebar">
            <SidebarHeader className="border-b border-[#EAE1DF] px-4 py-5">
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton
                            size="lg"
                            asChild
                            className="h-auto gap-3 px-1 py-2 hover:bg-transparent"
                        >
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent className="py-3">
                <NavMain items={uniqueItems} />
            </SidebarContent>

            <SidebarFooter className="border-t border-[#EAE1DF] px-3 py-3">
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
