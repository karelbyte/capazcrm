import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type SupplySourceForm = {
    id: number;
    description: string;
};

export default function EditSupplySource({ supplySource }: { supplySource: SupplySourceForm }) {
    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Fuentes', href: '/supply-sources' },
        { title: `Editar ${supplySource.description}`, href: `/supply-sources/${supplySource.id}/edit` },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Editar fuente" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Editar fuente" description="Actualiza la informacion de la fuente" />

                <Form action={`/supply-sources/${supplySource.id}`} method="patch" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div>
                                <label htmlFor="description" className="mb-1 block text-sm">Descripcion</label>
                                <input id="description" name="description" defaultValue={supplySource.description} className="w-full rounded-md border border-input px-3 py-2 text-sm" required />
                                <InputError message={errors.description} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Actualizar
                                </Button>
                                <Button asChild type="button" variant="outline">
                                    <Link href="/supply-sources">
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
