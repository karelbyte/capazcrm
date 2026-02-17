import { Form, Head, Link } from '@inertiajs/react';
import { Filter, Pencil, Plus } from 'lucide-react';
import ConfirmDeleteButton from '@/components/confirm-delete-button';
import Heading from '@/components/heading';
import PaginationLinks from '@/components/pagination-links';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type WellItem = {
    id: number;
    description: string;
    address: string | null;
    supply_source: string | null;
};

type PaginatedWells = {
    data: WellItem[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Pozos', href: '/wells' },
];

export default function WellsIndex({
    wells,
    filters,
}: {
    wells: PaginatedWells;
    filters: { search: string };
}) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Pozos" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex items-center justify-between">
                    <Heading title="Pozos" description="Catalogo de pozos con su fuente de abastecimiento" />
                    <Button asChild>
                        <Link href="/wells/create">
                            <Plus />
                            Nuevo pozo
                        </Link>
                    </Button>
                </div>

                <Form action="/wells" method="get" className="flex items-end gap-3">
                    <div className="w-full max-w-sm">
                        <label htmlFor="search" className="mb-1 block text-sm">Buscar</label>
                        <input
                            id="search"
                            name="search"
                            defaultValue={filters.search}
                            className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="Pozo, direccion o fuente"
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
                                <th className="px-4 py-3">Descripcion</th>
                                <th className="px-4 py-3">Fuente</th>
                                <th className="px-4 py-3">Direccion</th>
                                <th className="px-4 py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {wells.data.map((well) => (
                                <tr key={well.id} className="border-t">
                                    <td className="px-4 py-3">{well.description}</td>
                                    <td className="px-4 py-3">{well.supply_source ?? '-'}</td>
                                    <td className="px-4 py-3">{well.address ?? '-'}</td>
                                    <td className="px-4 py-3">
                                        <div className="flex gap-2">
                                            <Button asChild variant="outline" size="icon">
                                                <Link href={`/wells/${well.id}/edit`} title="Editar">
                                                    <Pencil />
                                                </Link>
                                            </Button>
                                            <ConfirmDeleteButton
                                                url={`/wells/${well.id}`}
                                                itemLabel={`el pozo ${well.description}`}
                                            />
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <PaginationLinks links={wells.links} />
            </div>
        </AppLayout>
    );
}
