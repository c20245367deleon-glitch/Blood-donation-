import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';
import { Activity, ArrowRight, CalendarDays, HeartPulse, Plus, Users } from 'lucide-react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

interface DashboardProps {
    stats: {
        donors: number;
        campaigns: number;
        phlebotomists: number;
        donations: number;
    };
    monthlyDonations: {
        month: string;
        count: number;
    }[];
    recentDonations: {
        id: number;
        date: string;
        time: string;
    }[];
}

export default function Dashboard({ stats, monthlyDonations, recentDonations }: DashboardProps) {
    const maxMonthlyDonations = Math.max(...monthlyDonations.map(({ count }) => count), 1);
    const cards = [
        {
            label: 'Registered donors',
            value: stats.donors,
            detail: 'Donor profiles',
            href: '/donors',
            icon: Users,
            color: 'bg-[#ef4b54]/10 text-[#ff858b]',
        },
        {
            label: 'Donation records',
            value: stats.donations,
            detail: 'Recorded donations',
            href: '/donation-logs',
            icon: HeartPulse,
            color: 'bg-[#ef4b54]/10 text-[#ff858b]',
        },
        {
            label: 'Campaigns',
            value: stats.campaigns,
            detail: 'Blood drive events',
            href: '/campaigns',
            icon: CalendarDays,
            color: 'bg-[#ef4b54]/10 text-[#ff858b]',
        },
        {
            label: 'Phlebotomists',
            value: stats.phlebotomists,
            detail: 'Registered staff',
            href: '/phlebotomists',
            icon: Activity,
            color: 'bg-[#ef4b54]/10 text-[#ff858b]',
        },
    ];
    const totalMonthlyDonations = monthlyDonations.reduce((total, { count }) => total + count, 0);

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <main className="flex flex-1 flex-col gap-6 bg-[#080c11] p-4 text-white md:gap-8 md:px-8 md:py-8 xl:px-10">
                <header className="flex flex-col justify-between gap-5 sm:flex-row sm:items-end">
                    <div className="flex flex-col gap-2">
                        <p className="text-xs font-bold tracking-[0.14em] text-[#ff727a] uppercase">Blood donation program</p>
                        <h1 className="text-3xl font-semibold tracking-tight">Dashboard</h1>
                        <p className="text-sm text-slate-400">A live overview of your donation activity and program.</p>
                    </div>
                    <div className="flex flex-wrap gap-2">
                        <a
                            href="/campaigns/create"
                            className="inline-flex min-h-10 items-center gap-2 rounded-lg border border-white/10 bg-white/[0.03] px-4 text-sm font-medium text-slate-200 transition hover:border-white/20 hover:bg-white/[0.07]"
                        >
                            New campaign
                        </a>
                        <a
                            href="/donation-logs/create"
                            className="inline-flex min-h-10 items-center gap-2 rounded-lg bg-[#ef4b54] px-4 text-sm font-semibold text-white transition hover:bg-[#fa5c65]"
                        >
                            <Plus aria-hidden="true" className="size-4" />
                            Record donation
                        </a>
                    </div>
                </header>

                <section aria-label="Program statistics" className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {cards.map(({ label, value, detail, href, icon: Icon, color }) => (
                        <article
                            key={label}
                            className="group rounded-xl border border-white/8 bg-[#111821] p-5 shadow-sm transition duration-200 hover:-translate-y-0.5 hover:border-white/15 hover:bg-[#141d27]"
                        >
                            <div className="flex items-start justify-between gap-4">
                                <div>
                                    <p className="text-sm text-slate-400">{label}</p>
                                    <p className="mt-3 text-3xl font-semibold tracking-tight">{value.toLocaleString()}</p>
                                </div>
                                <span className={`rounded-xl p-2.5 ${color}`}>
                                    <Icon aria-hidden="true" className="size-5" />
                                </span>
                            </div>
                            <div className="mt-5 flex items-center justify-between border-t border-white/8 pt-3">
                                <span className="text-xs text-slate-500">{detail}</span>
                                {href && (
                                    <a
                                        className="inline-flex items-center gap-1 text-xs font-medium text-slate-300 transition group-hover:text-white"
                                        href={href}
                                    >
                                        View
                                        <ArrowRight aria-hidden="true" className="size-3.5" />
                                    </a>
                                )}
                            </div>
                        </article>
                    ))}
                </section>

                <section className="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
                    <article className="rounded-xl border border-white/8 bg-[#111821] p-5 shadow-sm md:p-6">
                        <div className="flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 className="font-semibold">Donation activity</h2>
                                <p className="mt-1 text-sm text-slate-400">Donation records created over the last six months</p>
                            </div>
                            <span className="rounded-full border border-white/8 bg-white/[0.03] px-3 py-1 text-xs text-slate-400">
                                {totalMonthlyDonations.toLocaleString()} total
                            </span>
                        </div>
                        <div aria-label="Monthly donation records" className="mt-8 grid h-48 grid-cols-6 items-end gap-3 sm:gap-5" role="img">
                            {monthlyDonations.map(({ month, count }) => (
                                <div key={month} className="flex h-full flex-col items-center justify-end gap-2">
                                    <span className="text-xs font-medium text-slate-400">{count}</span>
                                    <div className="flex h-full w-full items-end overflow-hidden rounded-t-md bg-[#0c121a]">
                                        <div
                                            className="w-full rounded-t-md bg-[#ef4b54] transition-all duration-500"
                                            style={{ height: `${count === 0 ? 0 : Math.max((count / maxMonthlyDonations) * 100, 5)}%` }}
                                        />
                                    </div>
                                    <span className="text-xs text-slate-400">{month}</span>
                                </div>
                            ))}
                        </div>
                    </article>

                    <article className="rounded-xl border border-white/8 bg-[#111821] p-5 shadow-sm md:p-6">
                        <div className="flex items-center justify-between gap-3">
                            <div>
                                <h2 className="font-semibold">Recent donations</h2>
                                <p className="mt-1 text-sm text-slate-400">The latest donation records</p>
                            </div>
                            <a
                                aria-label="View all donation records"
                                className="rounded-lg p-2 text-[#ff727a] transition hover:bg-[#ef4b54]/10"
                                href="/donation-logs"
                            >
                                <ArrowRight aria-hidden="true" className="size-4" />
                            </a>
                        </div>
                        {recentDonations.length > 0 ? (
                            <ul className="mt-5 divide-y divide-white/8">
                                {recentDonations.map(({ id, date, time }) => (
                                    <li key={id} className="flex items-center justify-between gap-4 py-3.5 first:pt-0 last:pb-0">
                                        <div className="flex items-center gap-3">
                                            <span className="flex size-9 shrink-0 items-center justify-center rounded-full bg-[#ef4b54]/10 text-[#ff858b]">
                                                <HeartPulse aria-hidden="true" className="size-4" />
                                            </span>
                                            <div>
                                                <p className="text-sm font-medium">Donation record #{id}</p>
                                                <p className="mt-0.5 text-xs text-slate-400">{date}</p>
                                            </div>
                                        </div>
                                        <span className="shrink-0 text-xs text-slate-400">{time}</span>
                                    </li>
                                ))}
                            </ul>
                        ) : (
                            <div className="mt-5 rounded-lg border border-dashed border-white/10 px-4 py-8 text-center">
                                <p className="text-sm font-medium">No donations recorded yet</p>
                                <p className="mt-1 text-sm text-slate-400">New donation records will appear here.</p>
                            </div>
                        )}
                    </article>
                </section>
            </main>
        </AppLayout>
    );
}
