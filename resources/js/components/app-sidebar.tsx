import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import { Sidebar, SidebarContent, SidebarFooter, SidebarHeader, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { Link } from '@inertiajs/react';
import { CalendarDays, HeartPulse, LayoutGrid, Stethoscope, Users } from 'lucide-react';
import AppLogo from './app-logo';

const mainNavItems: NavItem[] = [
    {
        title: 'Dashboard',
        url: '/dashboard',
        icon: CalendarDays,
    },
    {
        title: 'Campaigns',
        url: '/campaigns',
        icon: LayoutGrid,
    },
    {
        title: 'Donors',
        url: '/donors',
        icon: Users,
    },
    {
        title: 'Donation Logs',
        url: '/donation-logs',
        icon: HeartPulse,
    },
    {
        title: 'Phlebotomists',
        url: '/phlebotomists',
        icon: Stethoscope,
    },
];

export function AppSidebar() {
    return (
        <Sidebar
            collapsible="icon"
            variant="sidebar"
            className="blood-donation-sidebar border-r border-white/8 bg-[#0b1017] text-slate-300"
        >
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href="/dashboard" prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={mainNavItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
