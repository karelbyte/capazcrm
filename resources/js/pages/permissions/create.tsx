import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import InputError from '@/components/input-error';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Permisos', href: '/permissions' },
    { title: 'Nuevo', href: '/permissions/create' },
];

export default function CreatePermission() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Nuevo permiso" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Nuevo permiso" description="Crea un permiso nuevo" />

                <Form action="/permissions" method="post" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label htmlFor="name" className="mb-1 block text-sm">Nombre</label>
                                    <input id="name" name="name" className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.name} />
                                </div>
                                <div>
                                    <label htmlFor="slug" className="mb-1 block text-sm">Slug</label>
                                    <input id="slug" name="slug" className="w-full rounded-md border border-input px-3 py-2 text-sm" placeholder="ej: users.manage" />
                                    <InputError message={errors.slug} />
                                </div>
                            </div>

                            <div>
                                <label htmlFor="description" className="mb-1 block text-sm">Descripcion</label>
                                <textarea id="description" name="description" className="w-full rounded-md border border-input px-3 py-2 text-sm" rows={3} />
                                <InputError message={errors.description} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Guardar
                                </Button>
                                <Button asChild type="button" variant="outline">
                                    <Link href="/permissions">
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
