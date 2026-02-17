import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import InputError from '@/components/input-error';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type Permission = { id: number; name: string };

type RoleForm = {
    id: number;
    name: string;
    slug: string;
    description: string | null;
    permission_ids: number[];
};

export default function EditRole({ role, permissions }: { role: RoleForm; permissions: Permission[] }) {
    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Roles', href: '/roles' },
        { title: `Editar ${role.name}`, href: `/roles/${role.id}/edit` },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Editar rol" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Editar rol" description="Actualiza datos y permisos" />

                <Form action={`/roles/${role.id}`} method="patch" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label htmlFor="name" className="mb-1 block text-sm">Nombre</label>
                                    <input id="name" name="name" defaultValue={role.name} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.name} />
                                </div>
                                <div>
                                    <label htmlFor="slug" className="mb-1 block text-sm">Slug</label>
                                    <input id="slug" name="slug" defaultValue={role.slug} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.slug} />
                                </div>
                            </div>

                            <div>
                                <label htmlFor="description" className="mb-1 block text-sm">Descripcion</label>
                                <textarea id="description" name="description" defaultValue={role.description ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" rows={3} />
                                <InputError message={errors.description} />
                            </div>

                            <div className="space-y-2">
                                <p className="text-sm font-medium">Permisos</p>
                                <div className="grid gap-2 sm:grid-cols-2">
                                    {permissions.map((permission) => (
                                        <label key={permission.id} className="flex items-center gap-2 text-sm">
                                            <input
                                                type="checkbox"
                                                name="permission_ids[]"
                                                value={permission.id}
                                                defaultChecked={role.permission_ids.includes(permission.id)}
                                            />
                                            {permission.name}
                                        </label>
                                    ))}
                                </div>
                                <InputError message={errors.permission_ids} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Actualizar
                                </Button>
                                <Button asChild type="button" variant="outline">
                                    <Link href="/roles">
                                        <Ban />
                                        Cancelar
                                    </Link>
                                </Button>
                            </div>
                        </>
                    )}
                </Form>
            </div>
        </AppLayout>
    );
}
