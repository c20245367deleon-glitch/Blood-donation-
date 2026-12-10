import { SidebarGroup, SidebarGroupLabel, SidebarMenu, SidebarMenuButton, SidebarMenuItem } from '@/components/ui/sidebar';
import { type NavItem } from '@/types';
import { usePage } from '@inertiajs/react';

export function NavMain({ items = [] }: { items: NavItem[] }) {
    const page = usePage();
    return (
        <SidebarGroup className="px-2 py-0">
            <SidebarGroupLabel className="mt-3 mb-2 px-3 text-[11px] font-bold tracking-[0.14em] text-slate-400 uppercase">
                Platform
            </SidebarGroupLabel>
            <SidebarMenu>
                {items.map((item) => (
                    <SidebarMenuItem key={item.title}>
                        <SidebarMenuButton
                            asChild
                            isActive={page.url === item.url || page.url.startsWith(`${item.url}/`)}
                            className="min-h-10 rounded-[10px] text-[13px] font-medium text-slate-300 hover:bg-white/5 hover:text-white data-[active=true]:border data-[active=true]:border-[#ef4b54]/20 data-[active=true]:bg-[#ef4b54]/[0.13] data-[active=true]:text-white"
                        >
                            <a href={item.url}>
                                {item.icon && <item.icon />}
                                <span>{item.title}</span>
                            </a>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                ))}
            </SidebarMenu>
        </SidebarGroup>
    );
}
