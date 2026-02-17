import { Form, Head, Link } from '@inertiajs/react';
import { Filter, Pencil, Plus } from 'lucide-react';
import ConfirmDeleteButton from '@/components/confirm-delete-button';
import Heading from '@/components/heading';
import PaginationLinks from '@/components/pagination-links';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type SupplySourceItem = {
    id: number;
    description: string;
};

type PaginatedSupplySources = {
    data: SupplySourceItem[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Fuentes', href: '/supply-sources' },
];

export default function SupplySourcesIndex({
    supplySources,
    filters,
}: {
    supplySources: PaginatedSupplySources;
    filters: { search: string };
}) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Fuentes" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex items-center justify-between">
                    <Heading title="Fuentes de abastecimiento" description="Catalogo de fuentes para relacionar pozos" />
                    <Button asChild>
                        <Link href="/supply-sources/create">
                            <Plus />
                            Nueva fuente
                        </Link>
                    </Button>
                </div>

                <Form action="/supply-sources" method="get" className="flex items-end gap-3">
                    <div className="w-full max-w-sm">
                        <label htmlFor="search" className="mb-1 block text-sm">Buscar</label>
                        <input
                            id="search"
                            name="search"
                            defaultValue={filters.search}
                            className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="Descripcion"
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
                                <th className="px-4 py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {supplySources.data.map((source) => (
                                <tr key={source.id} className="border-t">
                                    <td className="px-4 py-3">{source.description}</td>
                                    <td className="px-4 py-3">
                                        <div className="flex gap-2">
                                            <Button asChild variant="outline" size="icon">
                                                <Link href={`/supply-sources/${source.id}/edit`} title="Editar">
                                                    <Pencil />
                                                </Link>
                                            </Button>
                                            <ConfirmDeleteButton
                                                url={`/supply-sources/${source.id}`}
                                                itemLabel={`la fuente ${source.description}`}
                                            />
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <PaginationLinks links={supplySources.links} />
            </div>
        </AppLayout>
    );
}
