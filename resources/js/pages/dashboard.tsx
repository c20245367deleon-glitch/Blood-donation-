import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/react';
import { Activity, CalendarDays, HeartPulse, Users } from 'lucide-react';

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
            icon: Users,
            color: 'bg-rose-50 text-rose-600 dark:bg-rose-950 dark:text-rose-300',
        },
        {
            label: 'Donation records',
            value: stats.donations,
            icon: HeartPulse,
            color: 'bg-red-50 text-red-600 dark:bg-red-950 dark:text-red-300',
        },
        {
            label: 'Campaigns',
            value: stats.campaigns,
            icon: CalendarDays,
            color: 'bg-orange-50 text-orange-600 dark:bg-orange-950 dark:text-orange-300',
        },
        {
            label: 'Phlebotomists',
            value: stats.phlebotomists,
            icon: Activity,
            color: 'bg-sky-50 text-sky-600 dark:bg-sky-950 dark:text-sky-300',
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <main className="flex flex-1 flex-col gap-6 p-4 md:gap-8 md:p-8">
                <header className="flex flex-col gap-2">
                    <p className="text-sm font-medium text-rose-600 dark:text-rose-400">DONOR MANAGEMENT</p>
                    <h1 className="text-3xl font-semibold tracking-tight">Dashboard</h1>
                    <p className="text-muted-foreground">A quick overview of your blood donation program.</p>
                </header>

                <section aria-label="Program statistics" className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                    {cards.map(({ label, value, icon: Icon, color }) => (
                        <article key={label} className="bg-card rounded-xl border p-5 shadow-sm">
                            <div className="flex items-start justify-between gap-4">
                                <div>
                                    <p className="text-muted-foreground text-sm">{label}</p>
                                    <p className="mt-3 text-3xl font-semibold tracking-tight">{value.toLocaleString()}</p>
                                </div>
                                <span className={`rounded-lg p-2.5 ${color}`}>
                                    <Icon aria-hidden="true" className="size-5" />
                                </span>
                            </div>
                        </article>
                    ))}
                </section>

                <section className="grid gap-6 xl:grid-cols-[1.4fr_1fr]">
                    <article className="bg-card rounded-xl border p-5 shadow-sm md:p-6">
                        <div>
                            <h2 className="font-semibold">Donation activity</h2>
                            <p className="text-muted-foreground mt-1 text-sm">Donation records created over the last six months</p>
                        </div>
                        <div aria-label="Monthly donation records" className="mt-8 grid h-48 grid-cols-6 items-end gap-3 sm:gap-5" role="img">
                            {monthlyDonations.map(({ month, count }) => (
                                <div key={month} className="flex h-full flex-col items-center justify-end gap-2">
                                    <span className="text-muted-foreground text-xs font-medium">{count}</span>
                                    <div className="flex h-full w-full items-end">
                                        <div
                                            className="w-full rounded-t-md bg-rose-500 transition-all dark:bg-rose-400"
                                            style={{ height: `${Math.max((count / maxMonthlyDonations) * 100, 4)}%` }}
                                        />
                                    </div>
                                    <span className="text-muted-foreground text-xs">{month}</span>
                                </div>
                            ))}
                        </div>
                    </article>

                    <article className="bg-card rounded-xl border p-5 shadow-sm md:p-6">
                        <div className="flex items-center justify-between gap-3">
                            <div>
                                <h2 className="font-semibold">Recent donations</h2>
                                <p className="text-muted-foreground mt-1 text-sm">The latest donation records</p>
                            </div>
                            <HeartPulse aria-hidden="true" className="size-5 text-rose-500" />
                        </div>
                        {recentDonations.length > 0 ? (
                            <ul className="mt-5 divide-y">
                                {recentDonations.map(({ id, date, time }) => (
                                    <li key={id} className="flex items-center justify-between gap-4 py-3 first:pt-0 last:pb-0">
                                        <div className="flex items-center gap-3">
                                            <span className="flex size-9 items-center justify-center rounded-full bg-rose-50 text-rose-600 dark:bg-rose-950 dark:text-rose-300">
                                                <HeartPulse aria-hidden="true" className="size-4" />
                                            </span>
                                            <div>
                                                <p className="text-sm font-medium">Donation record #{id}</p>
                                                <p className="text-muted-foreground text-xs">{date}</p>
                                            </div>
                                        </div>
                                        <span className="text-muted-foreground text-xs">{time}</span>
                                    </li>
                                ))}
                            </ul>
                        ) : (
                            <div className="mt-5 rounded-lg border border-dashed px-4 py-8 text-center">
                                <p className="text-sm font-medium">No donations recorded yet</p>
                                <p className="text-muted-foreground mt-1 text-sm">New donation records will appear here.</p>
                            </div>
                        )}
                    </article>
                </section>
            </main>
        </AppLayout>
    );
}
