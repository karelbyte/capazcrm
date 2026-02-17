import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type WellOption = {
    id: number;
    description: string;
    supply_source: string | null;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Hipoclorito', href: '/hypochlorite-measurements' },
    { title: 'Nuevo', href: '/hypochlorite-measurements/create' },
];

export default function CreateHypochloriteMeasurement({ wells }: { wells: WellOption[] }) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Nueva medicion de hipoclorito" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Nueva medicion de hipoclorito" description="Registra una medicion de hipoclorito por pozo" />

                <Form action="/hypochlorite-measurements" method="post" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-3">
                                <div>
                                    <label htmlFor="well_id" className="mb-1 block text-sm">Pozo</label>
                                    <select id="well_id" name="well_id" className="w-full rounded-md border border-input px-3 py-2 text-sm" required>
                                        <option value="">Seleccionar</option>
                                        {wells.map((well) => (
                                            <option key={well.id} value={well.id}>{well.description} ({well.supply_source ?? '-'})</option>
                                        ))}
                                    </select>
                                    <InputError message={errors.well_id} />
                                </div>
                                <div>
                                    <label htmlFor="measured_on" className="mb-1 block text-sm">Fecha</label>
                                    <input id="measured_on" name="measured_on" type="date" className="w-full rounded-md border border-input px-3 py-2 text-sm" required />
                                    <InputError message={errors.measured_on} />
                                </div>
                                <div>
                                    <label htmlFor="measurement" className="mb-1 block text-sm">Medicion</label>
                                    <input id="measurement" name="measurement" type="number" step="0.01" min="0" className="w-full rounded-md border border-input px-3 py-2 text-sm" required />
                                    <InputError message={errors.measurement} />
                                </div>
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Guardar
                                </Button>
                                <Button asChild type="button" variant="outline">
                                    <Link href="/hypochlorite-measurements">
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
