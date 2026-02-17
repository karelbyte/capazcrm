import { Link } from '@inertiajs/react';
import { usePage } from '@inertiajs/react';
import { CarFront, Droplets, FileText, Gauge, LayoutGrid, Shield, ShieldCheck, ShieldHalf, Truck, Users } from 'lucide-react';
import { NavFooter } from '@/components/nav-footer';
import { NavMain } from '@/components/nav-main';
import { NavUser } from '@/components/nav-user';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import type { NavItem } from '@/types';
import AppLogo from './app-logo';
import { dashboard } from '@/routes';

type SidebarNavItem = NavItem & {
    requiredPermission?: string;
    items?: SidebarNavItem[];
};

const mainNavItems: SidebarNavItem[] = [
    {
        title: 'Panel',
        href: dashboard(),
        icon: LayoutGrid,
    },
    {
        title: 'Reportes',
        href: '/reportes/produccion-agua',
        icon: FileText,
        items: [
            {
                title: 'Produccion de agua',
                href: '/reportes/produccion-agua',
                requiredPermission: 'well-measurements.view',
            },
            {
                title: 'Hipoclorito',
                href: '/reportes/hipoclorito',
                requiredPermission: 'hypochlorite-measurements.view',
            },
        ],
    },
    {
        title: 'Vehiculos',
        href: '/vehicles',
        icon: CarFront,
    },
    
    {
        title: 'Reparaciones',
        href: '/mobile-repair-reports',
        icon: Truck,
    },
    {
        title: 'Fuentes',
        href: '/supply-sources',
        icon: Droplets,
        requiredPermission: 'supply-sources.view',
    },
    {
        title: 'Pozos',
        href: '/wells',
        icon:  ShieldHalf,
        requiredPermission: 'wells.view',
    },
   
    {
        title: 'Mediciones',
        href: '/well-measurements',
        icon: Gauge,
        items: [
            {
                title: 'Captura agua',
                href: '/well-measurements',
                requiredPermission: 'well-measurements.view',
            },
            {
                title: 'Captura hipoclorito',
                href: '/hypochlorite-measurements',
                requiredPermission: 'hypochlorite-measurements.view',
            },
        ],
    },
    {
        title: 'Roles',
        href: '/roles',
        icon: Shield,
    },
    {
        title: 'Permisos',
        href: '/permissions',
        icon: ShieldCheck,
    },
    {
        title: 'Usuarios',
        href: '/users',
        icon: Users,
    },
   
];

const footerNavItems: NavItem[] = [];

export function AppSidebar() {
    const { auth } = usePage<{ auth: { permissions?: string[] } }>().props;
    const permissions = auth?.permissions ?? [];
    const filterItems = (items: SidebarNavItem[]): SidebarNavItem[] => {
        return items
            .map((item) => {
                const children = item.items ? filterItems(item.items) : undefined;
                const allowedByPermission = !item.requiredPermission || permissions.includes(item.requiredPermission);
                const keepForChildren = !!children && children.length > 0;

                if (!allowedByPermission && !keepForChildren) {
                    return null;
                }

                return {
                    ...item,
                    items: children,
                };
            })
            .filter((item): item is SidebarNavItem => item !== null);
    };

    const visibleItems = filterItems(mainNavItems);

    return (
        <Sidebar collapsible="icon" variant="inset">
            <SidebarHeader>
                <SidebarMenu>
                    <SidebarMenuItem>
                        <SidebarMenuButton size="lg" asChild>
                            <Link href={dashboard()} prefetch>
                                <AppLogo />
                            </Link>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarHeader>

            <SidebarContent>
                <NavMain items={visibleItems} />
            </SidebarContent>

            <SidebarFooter>
                <NavFooter items={footerNavItems} className="mt-auto" />
                <NavUser />
            </SidebarFooter>
        </Sidebar>
    );
}
