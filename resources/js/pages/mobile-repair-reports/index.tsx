import { Form, Head, Link } from '@inertiajs/react';
import { Filter, Pencil, Plus, Printer } from 'lucide-react';
import ConfirmDeleteButton from '@/components/confirm-delete-button';
import Heading from '@/components/heading';
import PaginationLinks from '@/components/pagination-links';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type ReportItem = {
    id: number;
    vehicle: string | null;
    driver_name: string | null;
    mechanic_name: string | null;
    entry_at: string | null;
    exit_at: string | null;
    service_type: 'preventive' | 'corrective' | null;
};

type PaginatedReports = {
    data: ReportItem[];
    links: Array<{ url: string | null; label: string; active: boolean }>;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Reparaciones', href: '/mobile-repair-reports' },
];

const serviceTypeLabel: Record<string, string> = {
    preventive: 'Preventivo',
    corrective: 'Correctivo',
};

export default function MobileRepairReportsIndex({
    reports,
    filters,
}: {
    reports: PaginatedReports;
    filters: { search: string };
}) {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Reparaciones" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex items-center justify-between">
                    <Heading title="Reportes de reparacion" description="Control de mantenimiento de unidades moviles" />
                    <Button asChild>
                        <Link href="/mobile-repair-reports/create">
                            <Plus />
                            Nuevo reporte
                        </Link>
                    </Button>
                </div>

                <Form action="/mobile-repair-reports" method="get" className="flex items-end gap-3">
                    <div className="w-full max-w-sm">
                        <label htmlFor="search" className="mb-1 block text-sm">Buscar</label>
                        <input
                            id="search"
                            name="search"
                            defaultValue={filters.search}
                            className="w-full rounded-md border border-input bg-background px-3 py-2 text-sm"
                            placeholder="Unidad, chofer o mecanico"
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
                                <th className="px-4 py-3">Unidad</th>
                                <th className="px-4 py-3">Chofer</th>
                                <th className="px-4 py-3">Mecanico</th>
                                <th className="px-4 py-3">Tipo</th>
                                <th className="px-4 py-3">Entrada</th>
                                <th className="px-4 py-3">Salida</th>
                                <th className="px-4 py-3">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            {reports.data.map((report) => (
                                <tr key={report.id} className="border-t">
                                    <td className="px-4 py-3">{report.vehicle ?? '-'}</td>
                                    <td className="px-4 py-3">{report.driver_name ?? '-'}</td>
                                    <td className="px-4 py-3">{report.mechanic_name ?? '-'}</td>
                                    <td className="px-4 py-3">{report.service_type ? serviceTypeLabel[report.service_type] : '-'}</td>
                                    <td className="px-4 py-3">{report.entry_at ?? '-'}</td>
                                    <td className="px-4 py-3">{report.exit_at ?? '-'}</td>
                                    <td className="px-4 py-3">
                                        <div className="flex gap-2">
                                            <Button asChild variant="outline" size="icon">
                                                <Link href={`/mobile-repair-reports/${report.id}/edit`} title="Editar">
                                                    <Pencil />
                                                </Link>
                                            </Button>
                                            <Button asChild variant="outline" size="icon">
                                                <a href={`/mobile-repair-reports/${report.id}/print`} title="Imprimir" target="_blank" rel="noopener noreferrer">
                                                    <Printer />
                                                </a>
                                            </Button>
                                            <ConfirmDeleteButton
                                                url={`/mobile-repair-reports/${report.id}`}
                                                itemLabel={`el reporte #${report.id}`}
                                            />
                                        </div>
                                    </td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </div>

                <PaginationLinks links={reports.links} />
            </div>
        </AppLayout>
    );
}
