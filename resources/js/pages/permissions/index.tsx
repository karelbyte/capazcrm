import { Head, Link } from '@inertiajs/react';
import { Pencil, Plus } from 'lucide-react';
import ConfirmDeleteButton from '@/components/confirm-delete-button';
import Heading from '@/components/heading';
import PaginationLinks from '@/components/pagination-links';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type PermissionItem = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    roles_count: number;
};

type PaginatedPermissions = {
    data: PermissionItem[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Permisos', href: '/permissions' },
];

export default function PermissionsIndex({ permissions }: { permissions: PaginatedPermissions }) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Permisos" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex items-center justify-between">
                    <Heading title="Permisos" description="Permisos disponibles en el sistema" />
                    <Button asChild>
                        <Link href="/permissions/create">
                            <Plus />
                            Nuevo permiso
                        </Link>
                    </Button>
                </div>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-sm">
                        <thead className="bg-muted/40 text-left">
                            <tr>
                                <th className="px-4 py-3">Nombre</th>
                                <th className="px-4 py-3">Slug</th>
                                <th className="px-4 py-3">Roles asignados</th>
                                <th className="px-4 py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {permissions.data.map((permission) => (
                                <tr key={permission.id} className="border-t">
                                    <td className="px-4 py-3">{permission.name}</td>
                                    <td className="px-4 py-3">{permission.slug}</td>
                                    <td className="px-4 py-3">{permission.roles_count}</td>
                                    <td className="px-4 py-3">
                                        <div className="flex gap-2">
                                            <Button asChild variant="outline" size="icon">
                                                <Link href={`/permissions/${permission.id}/edit`} title="Editar">
                                                    <Pencil />
                                                </Link>
                                            </Button>
                                            <ConfirmDeleteButton
                                                url={`/permissions/${permission.id}`}
                                                itemLabel={`el permiso ${permission.name}`}
                                            />
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <PaginationLinks links={permissions.links} />
            </div>
        </AppLayout>
    );
}
