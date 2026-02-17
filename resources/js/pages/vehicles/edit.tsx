import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type VehicleForm = {
    id: number;
    code: string;
    license_plate: string;
    brand: string | null;
    model: string | null;
    year: number | null;
    color: string | null;
    is_active: boolean;
    notes: string | null;
};

export default function EditVehicle({ vehicle }: { vehicle: VehicleForm }) {
    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Vehiculos', href: '/vehicles' },
        { title: `Editar ${vehicle.code}`, href: `/vehicles/${vehicle.id}/edit` },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Editar vehiculo" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Editar vehiculo" description="Actualiza la informacion general del vehiculo" />

                <Form action={`/vehicles/${vehicle.id}`} method="patch" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label htmlFor="code" className="mb-1 block text-sm">Codigo</label>
                                    <input id="code" name="code" defaultValue={vehicle.code} className="w-full rounded-md border border-input px-3 py-2 text-sm" required />
                                    <InputError message={errors.code} />
                                </div>
                                <div>
                                    <label htmlFor="license_plate" className="mb-1 block text-sm">Matricula</label>
                                    <input id="license_plate" name="license_plate" defaultValue={vehicle.license_plate} className="w-full rounded-md border border-input px-3 py-2 text-sm" required />
                                    <InputError message={errors.license_plate} />
                                </div>
                                <div>
                                    <label htmlFor="brand" className="mb-1 block text-sm">Marca</label>
                                    <input id="brand" name="brand" defaultValue={vehicle.brand ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.brand} />
                                </div>
                                <div>
                                    <label htmlFor="model" className="mb-1 block text-sm">Modelo</label>
                                    <input id="model" name="model" defaultValue={vehicle.model ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.model} />
                                </div>
                                <div>
                                    <label htmlFor="year" className="mb-1 block text-sm">Anio</label>
                                    <input id="year" name="year" type="number" min="1900" max="2100" defaultValue={vehicle.year ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.year} />
                                </div>
                                <div>
                                    <label htmlFor="color" className="mb-1 block text-sm">Color</label>
                                    <input id="color" name="color" defaultValue={vehicle.color ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                    <InputError message={errors.color} />
                                </div>
                            </div>

                            <div className="space-y-2">
                                <label className="flex items-center gap-2 text-sm">
                                    <input type="checkbox" name="is_active" value="1" defaultChecked={vehicle.is_active} />
                                    Vehiculo activo
                                </label>
                            </div>

                            <div>
                                <label htmlFor="notes" className="mb-1 block text-sm">Notas</label>
                                <textarea id="notes" name="notes" rows={3} defaultValue={vehicle.notes ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                <InputError message={errors.notes} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Actualizar
                                </Button>
                                <Button asChild type="button" variant="outline">
                                    <Link href="/vehicles">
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
