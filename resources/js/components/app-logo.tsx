import { Stethoscope } from 'lucide-react';

export default function AppLogo() {
    return (
        <div className="flex min-w-0 items-center gap-3">
            <div className="flex size-10 shrink-0 items-center justify-center rounded-xl bg-[#B5000B] text-white shadow-sm shadow-[#B5000B]/20">
                <Stethoscope className="size-5" aria-hidden="true" />
            </div>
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
