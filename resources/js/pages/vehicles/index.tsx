import { Form, Head, Link } from '@inertiajs/react';
import { Filter, Pencil, Plus } from 'lucide-react';
import ConfirmDeleteButton from '@/components/confirm-delete-button';
import Heading from '@/components/heading';
import PaginationLinks from '@/components/pagination-links';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type VehicleItem = {
    id: number;
    code: string;
    license_plate: string;
    brand: string | null;
    model: string | null;
    year: number | null;
    color: string | null;
    is_active: boolean;
};

type PaginatedVehicles = {
    data: VehicleItem[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Vehiculos', href: '/vehicles' },
];

export default function VehiclesIndex({
    vehicles,
    filters,
}: {
    vehicles: PaginatedVehicles;
    filters: { search: string };
}) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Vehiculos" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex items-center justify-between">
                    <Heading title="Vehiculos" description="Catalogo general de vehiculos" />
                    <Button asChild>
                        <Link href="/vehicles/create">
                            <Plus />
                            Nuevo vehiculo
                        </Link>
                    </Button>
                </div>

                <Form action="/vehicles" method="get" className="flex items-end gap-3">
                    <div className="w-full max-w-sm">
                        <label htmlFor="search" className="mb-1 block text-sm">Buscar</label>
                        <input
                            id="search"
                            name="search"
                            defaultValue={filters.search}
                            className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="Codigo, matricula, marca o modelo"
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
                                <th className="px-4 py-3">Codigo</th>
                                <th className="px-4 py-3">Matricula</th>
                                <th className="px-4 py-3">Marca</th>
                                <th className="px-4 py-3">Modelo</th>
                                <th className="px-4 py-3">Anio</th>
                                <th className="px-4 py-3">Color</th>
                                <th className="px-4 py-3">Estado</th>
                                <th className="px-4 py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {vehicles.data.map((vehicle) => (
                                <tr key={vehicle.id} className="border-t">
                                    <td className="px-4 py-3">{vehicle.code}</td>
                                    <td className="px-4 py-3">{vehicle.license_plate}</td>
                                    <td className="px-4 py-3">{vehicle.brand ?? '-'}</td>
                                    <td className="px-4 py-3">{vehicle.model ?? '-'}</td>
                                    <td className="px-4 py-3">{vehicle.year ?? '-'}</td>
                                    <td className="px-4 py-3">{vehicle.color ?? '-'}</td>
                                    <td className="px-4 py-3">{vehicle.is_active ? 'Activo' : 'Inactivo'}</td>
                                    <td className="px-4 py-3">
                                        <div className="flex gap-2">
                                            <Button asChild variant="outline" size="icon">
                                                <Link href={`/vehicles/${vehicle.id}/edit`} title="Editar">
                                                    <Pencil />
                                                </Link>
                                            </Button>
                                            <ConfirmDeleteButton
                                                url={`/vehicles/${vehicle.id}`}
                                                itemLabel={`el vehiculo ${vehicle.code}`}
                                            />
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <PaginationLinks links={vehicles.links} />
            </div>
        </AppLayout>
    );
}
