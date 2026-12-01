import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';
import { ArrowRight, HeartPulse, ShieldCheck, Users } from 'lucide-react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title="Blood Donation" />
            <main className="relative min-h-screen overflow-hidden bg-[#080c11] text-white">
                <div className="pointer-events-none absolute inset-0">
                    <div className="absolute top-[-12rem] right-[-8rem] size-[34rem] rounded-full bg-[#ef4b54]/10 blur-[100px]" />
                    <div className="absolute bottom-[-16rem] left-[-10rem] size-[30rem] rounded-full bg-[#ef4b54]/5 blur-[120px]" />
                </div>

                <header className="relative z-10 border-b border-white/8">
                    <nav className="mx-auto flex h-20 max-w-7xl items-center justify-between px-5 sm:px-8" aria-label="Main navigation">
                        <Link href="/" className="flex items-center gap-3">
                            <span className="flex size-10 items-center justify-center rounded-xl bg-[#ef4b54] text-sm font-extrabold text-white">
                                B+
                            </span>
                            <span>
                                <span className="block text-sm font-semibold">Blood Donation</span>
                                <span className="block text-xs text-slate-400">Management platform</span>
                            </span>
                        </Link>

                        {auth.user ? (
                            <Link
                                href={route('dashboard')}
                                className="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#ef4b54] px-4 text-sm font-semibold text-white transition hover:bg-[#fa5c65]"
                            >
                                Open dashboard
                                <ArrowRight aria-hidden="true" className="size-4" />
                            </Link>
                        ) : (
                            <div className="flex items-center gap-2">
                                <Link
                                    href={route('login')}
                                    className="inline-flex min-h-10 items-center rounded-lg px-4 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white"
                                >
                                    Log in
                                </Link>
                                <Link
                                    href={route('register')}
                                    className="inline-flex min-h-10 items-center rounded-lg border border-white/10 bg-white/[0.03] px-4 text-sm font-semibold text-white transition hover:border-white/20 hover:bg-white/[0.07]"
                                >
                                    Register
                                </Link>
                            </div>
                        )}
                    </nav>
                </header>

                <section className="relative z-10 mx-auto grid min-h-[calc(100vh-5rem)] max-w-7xl items-center gap-12 px-5 py-12 sm:px-8 lg:grid-cols-[1.05fr_.95fr] lg:py-16">
                    <div className="max-w-2xl">
                        <div className="mb-5 inline-flex items-center gap-2 rounded-full border border-[#ef4b54]/20 bg-[#ef4b54]/10 px-3 py-1.5 text-xs font-bold tracking-[0.14em] text-[#ff858b] uppercase">
                            <ShieldCheck aria-hidden="true" className="size-4" />
                            Donation management
                        </div>
                        <h1 className="max-w-xl text-5xl font-semibold leading-[1.05] tracking-[-0.055em] sm:text-6xl lg:text-7xl">
                            Every donation
                            <span className="block text-[#ef4b54]">makes a difference.</span>
                        </h1>
                        <p className="mt-6 max-w-xl text-base leading-7 text-slate-400 sm:text-lg">
                            Manage donors, blood drives, and donation records in one secure and organized platform.
                        </p>

                        <div className="mt-8 flex flex-wrap gap-3">
                            {auth.user ? (
                                <Link
                                    href={route('dashboard')}
                                    className="inline-flex min-h-12 items-center gap-2 rounded-xl bg-[#ef4b54] px-5 text-sm font-semibold text-white shadow-lg shadow-[#ef4b54]/10 transition hover:-translate-y-0.5 hover:bg-[#fa5c65]"
                                >
                                    Go to dashboard
                                    <ArrowRight aria-hidden="true" className="size-4" />
                                </Link>
                            ) : (
                                <>
                                    <Link
                                        href={route('register')}
                                        className="inline-flex min-h-12 items-center gap-2 rounded-xl bg-[#ef4b54] px-5 text-sm font-semibold text-white shadow-lg shadow-[#ef4b54]/10 transition hover:-translate-y-0.5 hover:bg-[#fa5c65]"
                                    >
                                        Create account
                                        <ArrowRight aria-hidden="true" className="size-4" />
                                    </Link>
                                    <Link
                                        href={route('login')}
                                        className="inline-flex min-h-12 items-center rounded-xl border border-white/10 bg-white/[0.03] px-5 text-sm font-semibold text-white transition hover:border-white/20 hover:bg-white/[0.07]"
                                    >
                                        Sign in
                                    </Link>
                                </>
                            )}
                        </div>
                    </div>

                    <div className="relative mx-auto w-full max-w-xl lg:ml-auto">
                        <div className="absolute -inset-10 rounded-full border border-[#ef4b54]/5" />
                        <div className="relative rounded-3xl border border-white/8 bg-[#111821]/95 p-5 shadow-2xl shadow-black/20 sm:p-7">
                            <div className="flex items-center justify-between border-b border-white/8 pb-5">
                                <div>
                                    <p className="text-xs font-bold tracking-[0.12em] text-[#ff727a] uppercase">Platform overview</p>
                                    <h2 className="mt-1 text-xl font-semibold">Donation operations</h2>
                                </div>
                                <span className="flex size-11 items-center justify-center rounded-xl bg-[#ef4b54]/10 text-[#ff858b]">
                                    <HeartPulse aria-hidden="true" className="size-5" />
                                </span>
                            </div>

                            <div className="grid grid-cols-2 gap-3 pt-5">
                                <div className="rounded-2xl border border-white/8 bg-[#0c121a] p-4 sm:p-5">
                                    <Users aria-hidden="true" className="mb-5 size-5 text-[#ff858b]" />
                                    <p className="text-2xl font-semibold">Donors</p>
                                    <p className="mt-1 text-xs text-slate-400">Profiles & blood types</p>
                                </div>
                                <div className="rounded-2xl border border-white/8 bg-[#0c121a] p-4 sm:p-5">
                                    <HeartPulse aria-hidden="true" className="mb-5 size-5 text-[#ff858b]" />
                                    <p className="text-2xl font-semibold">Records</p>
                                    <p className="mt-1 text-xs text-slate-400">Donation history</p>
                                </div>
                            </div>

                            <div className="mt-3 rounded-2xl border border-white/8 bg-[#0c121a] p-5">
                                <div className="flex items-center justify-between">
                                    <div>
                                        <p className="text-sm font-semibold">Campaign coordination</p>
                                        <p className="mt-1 text-xs text-slate-400">Plan and organize blood drives</p>
                                    </div>
                                    <span className="inline-flex items-center rounded-full border border-[#ef4b54]/20 bg-[#ef4b54]/10 px-3 py-1 text-xs font-semibold text-[#ff858b]">
                                        Active
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </section>
            </main>
        </>
    );
}
