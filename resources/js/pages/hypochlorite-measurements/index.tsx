import { Form, Head, Link } from '@inertiajs/react';
import { Filter, Pencil, Plus } from 'lucide-react';
import ConfirmDeleteButton from '@/components/confirm-delete-button';
import Heading from '@/components/heading';
import PaginationLinks from '@/components/pagination-links';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type MeasurementItem = {
    id: number;
    well: string | null;
    supply_source: string | null;
    measured_on: string | null;
    measurement: string;
};

type PaginatedMeasurements = {
    data: MeasurementItem[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Hipoclorito', href: '/hypochlorite-measurements' },
];

export default function HypochloriteMeasurementsIndex({
    measurements,
    filters,
}: {
    measurements: PaginatedMeasurements;
    filters: { search: string };
}) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Hipoclorito" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex items-center justify-between">
                    <Heading title="Hipoclorito" description="Registro de mediciones de hipoclorito por pozo y fecha" />
                    <Button asChild>
                        <Link href="/hypochlorite-measurements/create">
                            <Plus />
                            Nueva medicion
                        </Link>
                    </Button>
                </div>

                <Form action="/hypochlorite-measurements" method="get" className="flex items-end gap-3">
                    <div className="w-full max-w-sm">
                        <label htmlFor="search" className="mb-1 block text-sm">Buscar</label>
                        <input
                            id="search"
                            name="search"
                            defaultValue={filters.search}
                            className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="Pozo o fuente"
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
                                <th className="px-4 py-3">Pozo</th>
                                <th className="px-4 py-3">Fuente</th>
                                <th className="px-4 py-3">Fecha</th>
                                <th className="px-4 py-3">Medicion</th>
                                <th className="px-4 py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {measurements.data.map((item) => (
                                <tr key={item.id} className="border-t">
                                    <td className="px-4 py-3">{item.well ?? '-'}</td>
                                    <td className="px-4 py-3">{item.supply_source ?? '-'}</td>
                                    <td className="px-4 py-3">{item.measured_on ?? '-'}</td>
                                    <td className="px-4 py-3">{item.measurement}</td>
                                    <td className="px-4 py-3">
                                        <div className="flex gap-2">
                                            <Button asChild variant="outline" size="icon">
                                                <Link href={`/hypochlorite-measurements/${item.id}/edit`} title="Editar">
                                                    <Pencil />
                                                </Link>
                                            </Button>
                                            <ConfirmDeleteButton
                                                url={`/hypochlorite-measurements/${item.id}`}
                                                itemLabel={`la medicion #${item.id}`}
                                            />
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <PaginationLinks links={measurements.links} />
            </div>
        </AppLayout>
    );
}
