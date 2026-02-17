import { Form, Head, Link } from '@inertiajs/react';
import { Filter, Pencil, Plus } from 'lucide-react';
import ConfirmDeleteButton from '@/components/confirm-delete-button';
import Heading from '@/components/heading';
import PaginationLinks from '@/components/pagination-links';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type UserItem = {
    id: number;
    name: string;
    email: string;
    can_access_system: boolean;
    roles: Array<{ id: number; name: string }>;
    user_types: Array<{ id: number; name: string }>;
};

type PaginatedUsers = {
    data: UserItem[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Usuarios', href: '/users' },
];

export default function UsersIndex({
    users,
    filters,
}: {
    users: PaginatedUsers;
    filters: { search: string };
}) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Usuarios" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex items-center justify-between">
                    <Heading title="Usuarios" description="Administra usuarios del sistema" />
                    <Button asChild>
                        <Link href="/users/create">
                            <Plus />
                            Nuevo usuario
                        </Link>
                    </Button>
                </div>

                <Form action="/users" method="get" className="flex items-end gap-3">
                    <div className="w-full max-w-sm">
                        <label htmlFor="search" className="mb-1 block text-sm">Buscar</label>
                        <input
                            id="search"
                            name="search"
                            defaultValue={filters.search}
                            className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="Nombre o correo"
                        />
                    </div>
                    <Button type="submit" variant="outline">
                        <Filter />
                        Filtrar
                    </Button>
                </Form>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-sm">
                        <thead className="bg-muted/40 text-left">
                            <tr>
                                <th className="px-4 py-3">Nombre</th>
                                <th className="px-4 py-3">Correo</th>
                                <th className="px-4 py-3">Roles</th>
                                <th className="px-4 py-3">Tipologia</th>
                                <th className="px-4 py-3">Acceso</th>
                                <th className="px-4 py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {users.data.map((user) => (
                                <tr key={user.id} className="border-t">
                                    <td className="px-4 py-3">{user.name}</td>
                                    <td className="px-4 py-3">{user.email}</td>
                                    <td className="px-4 py-3">{user.roles.map((role) => role.name).join(', ') || 'Sin rol'}</td>
                                    <td className="px-4 py-3">{user.user_types.map((userType) => userType.name).join(', ') || 'Sin tipologia'}</td>
                                    <td className="px-4 py-3">{user.can_access_system ? 'Activo' : 'Catalogo'}</td>
                                    <td className="px-4 py-3">
                                        <div className="flex gap-2">
                                            <Button asChild variant="outline" size="icon">
                                                <Link href={`/users/${user.id}/edit`} title="Editar">
                                                    <Pencil />
                                                </Link>
                                            </Button>
                                            <ConfirmDeleteButton
                                                url={`/users/${user.id}`}
                                                itemLabel={`el usuario ${user.name}`}
                                            />
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <PaginationLinks links={users.links} />
            </div>
        </AppLayout>
    );
}
