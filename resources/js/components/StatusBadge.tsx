const styles: Record<string, string> = {
    menunggu: "bg-amber-50 text-amber-700 ring-amber-200",
    diproses: "bg-blue-50 text-blue-700 ring-blue-200",
    terverifikasi: "bg-emerald-50 text-emerald-700 ring-emerald-200",
    ditolak: "bg-rose-50 text-rose-700 ring-rose-200",
    selesai: "bg-slate-100 text-slate-700 ring-slate-200",
};

export default function StatusBadge({ status }: { status: string }) {
    const key = status.toLowerCase();
    return (
        <span
            className={`inline-flex rounded-full px-2.5 py-1 text-xs font-medium ring-1 ring-inset ${styles[key] ?? styles.selesai}`}
        >
            {status.replaceAll("_", " ")}
        </span>
    );
}
