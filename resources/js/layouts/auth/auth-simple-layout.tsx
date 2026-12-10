import { Link } from '@inertiajs/react';

interface AuthLayoutProps {
    children: React.ReactNode;
    name?: string;
    title?: string;
    description?: string;
}

export default function AuthSimpleLayout({ children, title, description }: AuthLayoutProps) {
    return (
        <main className="relative flex min-h-svh items-center justify-center overflow-hidden bg-[#080c11] p-5 text-white">
            <div className="pointer-events-none absolute inset-0">
                <div className="absolute -top-40 right-[-8rem] size-[30rem] rounded-full bg-[#ef4b54]/10 blur-[110px]" />
                <div className="absolute bottom-[-14rem] left-[-8rem] size-[26rem] rounded-full bg-[#ef4b54]/5 blur-[120px]" />
            </div>
            <section className="relative z-10 w-full max-w-md">
                <Link href={route('home')} className="mb-7 flex items-center justify-center gap-3">
                    <span className="flex size-10 items-center justify-center rounded-xl bg-[#ef4b54] text-xs font-extrabold shadow-lg shadow-[#ef4b54]/15">
                        B+
                    </span>
                    <span>
                        <span className="block text-sm font-semibold">Blood Donation</span>
                        <span className="block text-xs text-slate-400">Management platform</span>
                    </span>
                </Link>
                <div className="rounded-2xl border border-white/8 bg-[#111821]/95 p-6 shadow-2xl shadow-black/30 sm:p-8">
                    <div className="mb-7 space-y-2">
                        <p className="text-xs font-bold tracking-[0.14em] text-[#ff727a] uppercase">Secure access</p>
                        <h1 className="text-2xl font-semibold tracking-tight">{title}</h1>
                        <p className="text-sm leading-6 text-slate-400">{description}</p>
                    </div>
                    {children}
                </div>
            </section>
        </main>
    );
}
