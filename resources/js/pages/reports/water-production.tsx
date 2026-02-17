import { Form, Head } from '@inertiajs/react';
import { Fragment, useRef } from 'react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type DayColumn = {
    date: string;
    label: string;
};

type WaterProductionRow = {
    id: number;
    well: string;
    source: string;
    values: Record<string, string | null>;
    total: string;
};

type WaterProductionGroup = {
    source: string;
    rows: WaterProductionRow[];
    subtotal_by_day: Record<string, string>;
    subtotal_total: string;
    well_count: number;
};

type WaterProductionPanel = {
    date_from: string;
    date_to: string;
    days: DayColumn[];
    groups: WaterProductionGroup[];
    totals_by_day: Record<string, string>;
    well_count: number;
    measurement_count: number;
    grand_total: string;
    average_per_day: string;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Reportes', href: '/reportes/produccion-agua' },
    { title: 'Produccion de agua', href: '/reportes/produccion-agua' },
];

export default function WaterProductionReport({ waterProduction }: { waterProduction: WaterProductionPanel }) {
    const dateFromRef = useRef<HTMLInputElement>(null);
    const dateToRef = useRef<HTMLInputElement>(null);

    const printReport = (): void => {
        const params = new URLSearchParams();
        const dateFrom = dateFromRef.current?.value ?? '';
        const dateTo = dateToRef.current?.value ?? '';

        if (dateFrom) {
            params.set('date_from', dateFrom);
        }

        if (dateTo) {
            params.set('date_to', dateTo);
        }

        const queryString = params.toString();
        const url = queryString ? `/reportes/produccion-agua/print?${queryString}` : '/reportes/produccion-agua/print';

        window.open(url, '_blank', 'noopener,noreferrer');
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Reporte produccion de agua" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex flex-col gap-4 rounded-lg border p-4 sm:flex-row sm:items-center sm:justify-between">
                    <Heading title="Reporte de produccion de agua" description="Vista consolidada de produccion por fuente y pozo" />
                    <img src="/Capaz-1536x475.png" alt="Capaz" className="h-14 w-auto object-contain" />
                </div>

                <Form action="/reportes/produccion-agua" method="get" className="rounded-lg border p-4">
                    <div className="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label htmlFor="date_from" className="mb-1 block text-sm">Fecha inicio</label>
                            <input
                                ref={dateFromRef}
                                id="date_from"
                                name="date_from"
                                type="date"
                                defaultValue={waterProduction.date_from}
                                className="w-full rounded-md border border-input px-3 py-2 text-sm"
                            />
                        </div>
                        <div>
                            <label htmlFor="date_to" className="mb-1 block text-sm">Fecha fin</label>
                            <input
                                ref={dateToRef}
                                id="date_to"
                                name="date_to"
                                type="date"
                                defaultValue={waterProduction.date_to}
                                className="w-full rounded-md border border-input px-3 py-2 text-sm"
                            />
                        </div>
                        <div className="flex items-end gap-2">
                            <Button type="submit">Aplicar rango</Button>
                            <Button type="button" variant="outline" onClick={printReport}>Imprimir</Button>
                        </div>
                    </div>
                </Form>

                <div className="grid gap-4 sm:grid-cols-4">
                    <div className="rounded-lg border p-4">
                        <p className="text-xs text-muted-foreground">Pozos en reporte</p>
                        <p className="text-2xl font-semibold">{waterProduction.well_count}</p>
                    </div>
                    <div className="rounded-lg border p-4">
                        <p className="text-xs text-muted-foreground">Mediciones capturadas</p>
                        <p className="text-2xl font-semibold">{waterProduction.measurement_count}</p>
                    </div>
                    <div className="rounded-lg border p-4">
                        <p className="text-xs text-muted-foreground">Produccion total</p>
                        <p className="text-2xl font-semibold">{waterProduction.grand_total}</p>
                    </div>
                    <div className="rounded-lg border p-4">
                        <p className="text-xs text-muted-foreground">Promedio diario</p>
                        <p className="text-2xl font-semibold">{waterProduction.average_per_day}</p>
                    </div>
                </div>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-sm">
                        <thead className="bg-muted/40 text-left">
                            <tr>
                                <th className="px-3 py-3">Pozo</th>
                                {waterProduction.days.map((day) => (
                                    <th key={day.date} className="px-3 py-3 text-right">{day.label}</th>
                                ))}
                                <th className="px-3 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            {waterProduction.groups.map((group) => (
                                <Fragment key={group.source}>
                                    <tr className="border-t bg-muted/30">
                                        <td className="px-3 py-2 font-semibold">{group.source} ({group.well_count} pozos)</td>
                                        {waterProduction.days.map((day) => (
                                            <td key={`source-day-${group.source}-${day.date}`} className="px-3 py-2" />
                                        ))}
                                        <td className="px-3 py-2" />
                                    </tr>

                                    {group.rows.map((row) => (
                                        <tr key={row.id} className="border-t">
                                            <td className="px-3 py-2 pl-6">{row.well}</td>
                                            {waterProduction.days.map((day) => (
                                                <td key={`${row.id}-${day.date}`} className="px-3 py-2 text-right">{row.values[day.date] ?? '-'}</td>
                                            ))}
                                            <td className="px-3 py-2 text-right font-medium">{row.total}</td>
                                        </tr>
                                    ))}

                                    <tr className="border-t bg-muted/10 font-medium">
                                        <td className="px-3 py-2">Subtotal {group.source}</td>
                                        {waterProduction.days.map((day) => (
                                            <td key={`subtotal-day-${group.source}-${day.date}`} className="px-3 py-2 text-right">{group.subtotal_by_day[day.date]}</td>
                                        ))}
                                        <td className="px-3 py-2 text-right">{group.subtotal_total}</td>
                                    </tr>
                                </Fragment>
                            ))}
                            <tr className="border-t bg-muted/20 font-semibold">
                                <td className="px-3 py-2">Total diario</td>
                                {waterProduction.days.map((day) => (
                                    <td key={`total-${day.date}`} className="px-3 py-2 text-right">{waterProduction.totals_by_day[day.date]}</td>
                                ))}
                                <td className="px-3 py-2 text-right">{waterProduction.grand_total}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </AppLayout>
    );
}
