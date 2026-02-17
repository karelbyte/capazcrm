import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import InputError from '@/components/input-error';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type Role = { id: number; name: string };
type UserType = { id: number; name: string };

type UserForm = {
    id: number;
    name: string;
    email: string;
    can_access_system: boolean;
    notes: string | null;
    role_ids: number[];
    user_type_ids: number[];
};

export default function EditUser({ user, roles, userTypes }: { user: UserForm; roles: Role[]; userTypes: UserType[] }) {
    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Usuarios', href: '/users' },
        { title: `Editar ${user.name}`, href: `/users/${user.id}/edit` },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Editar usuario" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Editar usuario" description="Actualiza datos, roles y acceso" />

                <Form action={`/users/${user.id}`} method="patch" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label htmlFor="name" className="mb-1 block text-sm">Nombre</label>
                                    <input id="name" name="name" defaultValue={user.name} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.name} />
                                </div>
                                <div>
                                    <label htmlFor="email" className="mb-1 block text-sm">Correo</label>
                                    <input id="email" name="email" type="email" defaultValue={user.email} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.email} />
                                </div>
                                <div>
                                    <label htmlFor="password" className="mb-1 block text-sm">Nueva contrasena (opcional)</label>
                                    <input id="password" name="password" type="password" className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.password} />
                                </div>
                                <div>
                                    <label htmlFor="password_confirmation" className="mb-1 block text-sm">Confirmar nueva contrasena</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password" className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                </div>
                            </div>

                            <div className="space-y-2">
                                <p className="text-sm font-medium">Roles</p>
                                <div className="grid gap-2 sm:grid-cols-2">
                                    {roles.map((role) => (
                                        <label key={role.id} className="flex items-center gap-2 text-sm">
                                            <input
                                                type="checkbox"
                                                name="role_ids[]"
                                                value={role.id}
                                                defaultChecked={user.role_ids.includes(role.id)}
                                            />
                                            {role.name}
                                        </label>
                                    ))}
                                </div>
                                <InputError message={errors.role_ids} />
                            </div>

                            <div className="space-y-2">
                                <p className="text-sm font-medium">Tipologia de usuario</p>
                                <div className="grid gap-2 sm:grid-cols-2">
                                    {userTypes.map((userType) => (
                                        <label key={userType.id} className="flex items-center gap-2 text-sm">
                                            <input
                                                type="checkbox"
                                                name="user_type_ids[]"
                                                value={userType.id}
                                                defaultChecked={user.user_type_ids.includes(userType.id)}
                                            />
                                            {userType.name}
                                        </label>
                                    ))}
                                </div>
                                <InputError message={errors.user_type_ids} />
                            </div>

                            <div className="space-y-2">
                                <label className="flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="can_access_system" value="1" defaultChecked={user.can_access_system} />
                                    Puede ingresar al sistema
                                </label>
                            </div>

                            <div>
                                <label htmlFor="notes" className="mb-1 block text-sm">Notas</label>
                                <textarea id="notes" name="notes" defaultValue={user.notes ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" rows={3} />
                                <InputError message={errors.notes} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Actualizar
                                </Button>
                                <Button asChild type="button" variant="outline">
                                    <Link href="/users">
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
