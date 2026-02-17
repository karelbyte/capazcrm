import { Form, Head } from '@inertiajs/react';
import { useRef } from 'react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type DayColumn = {
    date: string;
    label: string;
};

type HypochloriteRow = {
    id: number;
    well: string;
    values: Record<string, string | null>;
    total: string;
};

type HypochloritePanel = {
    date_from: string;
    date_to: string;
    days: DayColumn[];
    rows: HypochloriteRow[];
    totals_by_day: Record<string, string>;
    well_count: number;
    measurement_count: number;
    grand_total: string;
    average_per_day: string;
};

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Reportes', href: '/reportes/hipoclorito' },
    { title: 'Hipoclorito', href: '/reportes/hipoclorito' },
];

export default function HypochloriteReport({ hypochloriteReport }: { hypochloriteReport: HypochloritePanel }) {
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
        const url = queryString ? `/reportes/hipoclorito/print?${queryString}` : '/reportes/hipoclorito/print';

        window.open(url, '_blank', 'noopener,noreferrer');
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Reporte hipoclorito" />

            <div className="space-y-6 p-4 sm:p-6">
                <div className="flex flex-col gap-4 rounded-lg border p-4 sm:flex-row sm:items-center sm:justify-between">
                    <Heading title="Reporte de hipoclorito" description="Vista consolidada por pozo (sin segmentacion por fuente)" />
                    <img src="/Capaz-1536x475.png" alt="Capaz" className="h-14 w-auto object-contain" />
                </div>

                <Form action="/reportes/hipoclorito" method="get" className="rounded-lg border p-4">
                    <div className="grid gap-4 sm:grid-cols-3">
                        <div>
                            <label htmlFor="date_from" className="mb-1 block text-sm">Fecha inicio</label>
                            <input ref={dateFromRef} id="date_from" name="date_from" type="date" defaultValue={hypochloriteReport.date_from} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                        </div>
                        <div>
                            <label htmlFor="date_to" className="mb-1 block text-sm">Fecha fin</label>
                            <input ref={dateToRef} id="date_to" name="date_to" type="date" defaultValue={hypochloriteReport.date_to} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                        </div>
                        <div className="flex items-end gap-2">
                            <Button type="submit">Aplicar rango</Button>
                            <Button type="button" variant="outline" onClick={printReport}>Imprimir</Button>
                        </div>
                    </div>
                </Form>

                <div className="grid gap-4 sm:grid-cols-4">
                    <div className="rounded-lg border p-4"><p className="text-xs text-muted-foreground">Pozos en reporte</p><p className="text-2xl font-semibold">{hypochloriteReport.well_count}</p></div>
                    <div className="rounded-lg border p-4"><p className="text-xs text-muted-foreground">Mediciones capturadas</p><p className="text-2xl font-semibold">{hypochloriteReport.measurement_count}</p></div>
                    <div className="rounded-lg border p-4"><p className="text-xs text-muted-foreground">Total hipoclorito</p><p className="text-2xl font-semibold">{hypochloriteReport.grand_total}</p></div>
                    <div className="rounded-lg border p-4"><p className="text-xs text-muted-foreground">Promedio diario</p><p className="text-2xl font-semibold">{hypochloriteReport.average_per_day}</p></div>
                </div>

                <div className="overflow-x-auto rounded-lg border">
                    <table className="w-full text-sm">
                        <thead className="bg-muted/40 text-left">
                            <tr>
                                <th className="px-3 py-3">Pozo</th>
                                {hypochloriteReport.days.map((day) => (
                                    <th key={day.date} className="px-3 py-3 text-right">{day.label}</th>
                                ))}
                                <th className="px-3 py-3 text-right">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            {hypochloriteReport.rows.map((row) => (
                                <tr key={row.id} className="border-t">
                                    <td className="px-3 py-2">{row.well}</td>
                                    {hypochloriteReport.days.map((day) => (
                                        <td key={`${row.id}-${day.date}`} className="px-3 py-2 text-right">{row.values[day.date] ?? '-'}</td>
                                    ))}
                                    <td className="px-3 py-2 text-right font-medium">{row.total}</td>
                                </tr>
                            ))}
                            <tr className="border-t bg-muted/20 font-semibold">
                                <td className="px-3 py-2">Total diario</td>
                                {hypochloriteReport.days.map((day) => (
                                    <td key={`total-${day.date}`} className="px-3 py-2 text-right">{hypochloriteReport.totals_by_day[day.date]}</td>
                                ))}
                                <td className="px-3 py-2 text-right">{hypochloriteReport.grand_total}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </AppLayout>
    );
}
