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

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Pozos', href: '/wells' },
    { title: 'Nuevo', href: '/wells/create' },
];

export default function CreateWell({ supplySources }: { supplySources: SupplySourceOption[] }) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Nuevo pozo" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Nuevo pozo" description="Registra un pozo y su fuente de abastecimiento" />

                <Form action="/wells" method="post" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label htmlFor="supply_source_id" className="mb-1 block text-sm">Fuente</label>
                                    <select id="supply_source_id" name="supply_source_id" className="w-full rounded-md border border-input px-3 py-2 text-sm" required>
                                        <option value="">Seleccionar</option>
                                        {supplySources.map((source) => (
                                            <option key={source.id} value={source.id}>{source.description}</option>
                                        ))}
                                    </select>
                                    <InputError message={errors.supply_source_id} />
                                </div>
                                <div>
                                    <label htmlFor="description" className="mb-1 block text-sm">Descripcion</label>
                                    <input id="description" name="description" className="w-full rounded-md border border-input px-3 py-2 text-sm" required />
                                    <InputError message={errors.description} />
                                </div>
                            </div>

                            <div>
                                <label htmlFor="address" className="mb-1 block text-sm">Direccion</label>
                                <input id="address" name="address" className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                <InputError message={errors.address} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Guardar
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
