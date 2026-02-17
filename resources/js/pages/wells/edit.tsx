import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type SupplySourceOption = {
    id: number;
    description: string;
};

type WellForm = {
    id: number;
    supply_source_id: number;
    description: string;
    address: string | null;
};

export default function EditWell({
    well,
    supplySources,
}: {
    well: WellForm;
    supplySources: SupplySourceOption[];
}) {
    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Pozos', href: '/wells' },
        { title: `Editar ${well.description}`, href: `/wells/${well.id}/edit` },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Editar pozo" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Editar pozo" description="Actualiza la informacion del pozo" />

                <Form action={`/wells/${well.id}`} method="patch" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label htmlFor="supply_source_id" className="mb-1 block text-sm">Fuente</label>
                                    <select id="supply_source_id" name="supply_source_id" defaultValue={well.supply_source_id} className="w-full rounded-md border border-input px-3 py-2 text-sm" required>
                                        <option value="">Seleccionar</option>
                                        {supplySources.map((source) => (
                                            <option key={source.id} value={source.id}>{source.description}</option>
                                        ))}
                                    </select>
                                    <InputError message={errors.supply_source_id} />
                                </div>
                                <div>
                                    <label htmlFor="description" className="mb-1 block text-sm">Descripcion</label>
                                    <input id="description" name="description" defaultValue={well.description} className="w-full rounded-md border border-input px-3 py-2 text-sm" required />
                                    <InputError message={errors.description} />
                                </div>
                            </div>

                            <div>
                                <label htmlFor="address" className="mb-1 block text-sm">Direccion</label>
                                <input id="address" name="address" defaultValue={well.address ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                <InputError message={errors.address} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Actualizar
                                </Button>
                                <Button asChild type="button" variant="outline">
                                    <Link href="/wells">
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
