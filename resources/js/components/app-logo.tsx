export default function AppLogo() {
    return (
        <>
            <div className="flex aspect-square size-9 items-center justify-center rounded-xl bg-[#ef4b54] text-xs font-extrabold text-white">
                B+
            </div>
            <div className="ml-1 grid flex-1 text-left text-sm">
                <span className="mb-0.5 truncate leading-none font-semibold text-white">Blood Donation</span>
                <span className="truncate text-[11px] text-slate-400">Management platform</span>
            </div>
        </>
    );
}
