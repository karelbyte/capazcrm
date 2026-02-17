import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import InputError from '@/components/input-error';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type Role = { id: number; name: string };
type UserType = { id: number; name: string };

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Usuarios', href: '/users' },
    { title: 'Nuevo', href: '/users/create' },
];

export default function CreateUser({ roles, userTypes }: { roles: Role[]; userTypes: UserType[] }) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Nuevo usuario" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Nuevo usuario" description="Crea un usuario y asigna roles" />

                <Form action="/users" method="post" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label htmlFor="name" className="mb-1 block text-sm">Nombre</label>
                                    <input id="name" name="name" className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.name} />
                                </div>
                                <div>
                                    <label htmlFor="email" className="mb-1 block text-sm">Correo</label>
                                    <input id="email" name="email" type="email" className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.email} />
                                </div>
                                <div>
                                    <label htmlFor="password" className="mb-1 block text-sm">Contrasena</label>
                                    <input id="password" name="password" type="password" className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.password} />
                                </div>
                                <div>
                                    <label htmlFor="password_confirmation" className="mb-1 block text-sm">Confirmar contrasena</label>
                                    <input id="password_confirmation" name="password_confirmation" type="password" className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                </div>
                            </div>

                            <div className="space-y-2">
                                <p className="text-sm font-medium">Roles</p>
                                <div className="grid gap-2 sm:grid-cols-2">
                                    {roles.map((role) => (
                                        <label key={role.id} className="flex items-center gap-2 text-sm">
                                            <input type="checkbox" name="role_ids[]" value={role.id} />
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
                                            <input type="checkbox" name="user_type_ids[]" value={userType.id} />
                                            {userType.name}
                                        </label>
                                    ))}
                                </div>
                                <InputError message={errors.user_type_ids} />
                            </div>

                            <div className="space-y-2">
                                <label className="flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="can_access_system" value="1" defaultChecked />
                                    Puede ingresar al sistema
                                </label>
                            </div>

                            <div>
                                <label htmlFor="notes" className="mb-1 block text-sm">Notas</label>
                                <textarea id="notes" name="notes" className="w-full rounded-md border border-input px-3 py-2 text-sm" rows={3} />
                                <InputError message={errors.notes} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Guardar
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
