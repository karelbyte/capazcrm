import { Head, Link } from '@inertiajs/react';
import { Pencil, Plus } from 'lucide-react';
import ConfirmDeleteButton from '@/components/confirm-delete-button';
import Heading from '@/components/heading';
import PaginationLinks from '@/components/pagination-links';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type RoleItem = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    users_count: number;
    permissions: Array<{ id: number; name: string }>;
};

type PaginatedRoles = {
    data: RoleItem[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Roles', href: '/roles' },
];

export default function RolesIndex({ roles }: { roles: PaginatedRoles }) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Roles" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex items-center justify-between">
                    <Heading title="Roles" description="Define roles y permisos agrupados" />
                    <Button asChild>
                        <Link href="/roles/create">
                            <Plus />
                            Nuevo rol
                        </Link>
                    </Button>
                </div>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-sm">
                        <thead className="bg-muted/40 text-left">
                            <tr>
                                <th className="px-4 py-3">Nombre</th>
                                <th className="px-4 py-3">Slug</th>
                                <th className="px-4 py-3">Permisos</th>
                                <th className="px-4 py-3">Usuarios</th>
                                <th className="px-4 py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {roles.data.map((role) => (
                                <tr key={role.id} className="border-t">
                                    <td className="px-4 py-3">{role.name}</td>
                                    <td className="px-4 py-3">{role.slug}</td>
                                    <td className="px-4 py-3">{role.permissions.map((permission) => permission.name).join(', ') || 'Sin permisos'}</td>
                                    <td className="px-4 py-3">{role.users_count}</td>
                                    <td className="px-4 py-3">
                                        <div className="flex gap-2">
                                            <Button asChild variant="outline" size="icon">
                                                <Link href={`/roles/${role.id}/edit`} title="Editar">
                                                    <Pencil />
                                                </Link>
                                            </Button>
                                            <ConfirmDeleteButton
                                                url={`/roles/${role.id}`}
                                                itemLabel={`el rol ${role.name}`}
                                            />
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <PaginationLinks links={roles.links} />
            </div>
        </AppLayout>
    );
}
