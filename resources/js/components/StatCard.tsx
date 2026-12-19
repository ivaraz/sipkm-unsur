export default function StatCard({
    label,
    value,
    detail,
}: {
    label: string;
    value: string | number;
    detail?: string;
}) {
    return (
        <section className="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <p className="text-sm text-slate-500">{label}</p>
            <p className="mt-3 text-2xl font-semibold text-slate-900">
                {value}
            </p>
            {detail && <p className="mt-1 text-xs text-slate-500">{detail}</p>}
        </section>
    );
}
