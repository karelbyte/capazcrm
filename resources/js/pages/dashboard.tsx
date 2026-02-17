import { Head, Link } from '@inertiajs/react';
import Heading from '@/components/heading';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';
import { dashboard } from '@/routes';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Panel',
        href: dashboard().url,
    },
];

export default function Dashboard() {
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Panel" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Panel principal" description="Espacio libre para indicadores generales del sistema" />

                <div className="rounded-lg border p-6">
                    <p className="text-sm text-muted-foreground">
                        Los reportes operativos se movieron al menu <strong>Reportes</strong>.
                    </p>
                    <div className="mt-4 flex flex-wrap gap-2">
                        <Button asChild>
                            <Link href="/reportes/produccion-agua">Reporte de produccion de agua</Link>
                        </Button>
                        <Button asChild variant="outline">
                            <Link href="/reportes/hipoclorito">Reporte de hipoclorito</Link>
                        </Button>
                    </div>
                </div>
            </div>
        </AppLayout>
    );
}
