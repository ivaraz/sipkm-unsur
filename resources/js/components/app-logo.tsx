export default function AppLogo() {
    return (
        <div className="flex min-w-0 items-center gap-3">
            <img
                src="/assets/logo_unsur.png"
                alt="Logo Universitas Suryakancana"
                className="size-10 shrink-0 rounded-xl bg-white object-contain p-0.5 shadow-sm"
            />
            <div className="grid min-w-0 flex-1 text-left">
                <span className="truncate text-base leading-tight font-extrabold tracking-wide text-[#93000A]">
                    SiPKM
                </span>
                <span className="mt-1 truncate text-[10px] leading-tight font-medium text-[#8B7773]">
                    Pemeriksaan Kesehatan
                </span>
            </div>
        </div>
    );
}
