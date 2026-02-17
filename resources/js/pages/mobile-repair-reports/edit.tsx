import { Form, Head, Link } from '@inertiajs/react';
import { Ban, Save } from 'lucide-react';
import { useRef, type RefObject } from 'react';
import Heading from '@/components/heading';
import InputError from '@/components/input-error';
import { Button } from '@/components/ui/button';
import AppLayout from '@/layouts/app-layout';
import type { BreadcrumbItem } from '@/types';

type UserOption = { id: number; name: string };
type ServiceTypeOption = { value: string; label: string };
type VehicleOption = { id: number; code: string | null; license_plate: string | null };

type ReportForm = {
    id: number;
    vehicle_id: number | null;
    driver_id: number | null;
    receiving_mechanic_id: number | null;
    entry_at: string | null;
    reported_issue: string | null;
    service_type: 'preventive' | 'corrective' | null;
    revision: string | null;
    observations: string | null;
    exit_at: string | null;
};

export default function EditMobileRepairReport({
    report,
    vehicles,
    drivers,
    mechanics,
    serviceTypes,
}: {
    report: ReportForm;
    vehicles: VehicleOption[];
    drivers: UserOption[];
    mechanics: UserOption[];
    serviceTypes: ServiceTypeOption[];
}) {
    const entryAtRef = useRef<HTMLInputElement>(null);
    const exitAtRef = useRef<HTMLInputElement>(null);

    const formatDateTimeLocal = (date: Date): string => {
        const year = date.getFullYear();
        const month = String(date.getMonth() + 1).padStart(2, '0');
        const day = String(date.getDate()).padStart(2, '0');
        const hours = String(date.getHours()).padStart(2, '0');
        const minutes = String(date.getMinutes()).padStart(2, '0');

        return `${year}-${month}-${day}T${hours}:${minutes}`;
    };

    const setNow = (ref: RefObject<HTMLInputElement | null>): void => {
        if (!ref.current) {
            return;
        }

        ref.current.value = formatDateTimeLocal(new Date());
    };

    const addMinutes = (ref: RefObject<HTMLInputElement | null>, minutes: number): void => {
        if (!ref.current) {
            return;
        }

        const baseDate = ref.current.value ? new Date(ref.current.value) : new Date();
        baseDate.setMinutes(baseDate.getMinutes() + minutes);
        ref.current.value = formatDateTimeLocal(baseDate);
    };

    const breadcrumbs: BreadcrumbItem[] = [
        { title: 'Reparaciones', href: '/mobile-repair-reports' },
        { title: `Editar #${report.id}`, href: `/mobile-repair-reports/${report.id}/edit` },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Editar reporte" />

            <div className="space-y-6 p-4 sm:p-6">
                <Heading title="Editar reporte" description="Actualiza la informacion de la reparacion" />

                <Form action={`/mobile-repair-reports/${report.id}`} method="patch" className="space-y-4 rounded-lg border p-4">
                    {({ errors, processing }) => (
                        <>
                            <div className="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <label htmlFor="vehicle_id" className="mb-1 block text-sm">N. movil</label>
                                    <select
                                        id="vehicle_id"
                                        name="vehicle_id"
                                        defaultValue={report.vehicle_id ?? ''}
                                        className="w-full rounded-md border border-input px-3 py-2 text-sm"
                                        required
                                    >
                                        <option value="">Seleccionar</option>
                                        {vehicles.map((vehicle) => (
                                            <option key={vehicle.id} value={vehicle.id}>
                                                {vehicle.code} - {vehicle.license_plate}
                                            </option>
                                        ))}
                                    </select>
                                    <InputError message={errors.vehicle_id} />
                                </div>
                                <div>
                                    <label htmlFor="service_type" className="mb-1 block text-sm">Tipo de servicio</label>
                                    <select
                                        id="service_type"
                                        name="service_type"
                                        defaultValue={report.service_type ?? ''}
                                        className="w-full rounded-md border border-input px-3 py-2 text-sm"
                                    >
                                        <option value="">Seleccionar</option>
                                        {serviceTypes.map((type) => (
                                            <option key={type.value} value={type.value}>{type.label}</option>
                                        ))}
                                    </select>
                                    <InputError message={errors.service_type} />
                                </div>
                                <div>
                                    <label htmlFor="driver_id" className="mb-1 block text-sm">Chofer</label>
                                    <select
                                        id="driver_id"
                                        name="driver_id"
                                        defaultValue={report.driver_id ?? ''}
                                        className="w-full rounded-md border border-input px-3 py-2 text-sm"
                                    >
                                        <option value="">Seleccionar</option>
                                        {drivers.map((driver) => (
                                            <option key={driver.id} value={driver.id}>{driver.name}</option>
                                        ))}
                                    </select>
                                    <InputError message={errors.driver_id} />
                                </div>
                                <div>
                                    <label htmlFor="receiving_mechanic_id" className="mb-1 block text-sm">Mecanico que recibe</label>
                                    <select
                                        id="receiving_mechanic_id"
                                        name="receiving_mechanic_id"
                                        defaultValue={report.receiving_mechanic_id ?? ''}
                                        className="w-full rounded-md border border-input px-3 py-2 text-sm"
                                    >
                                        <option value="">Seleccionar</option>
                                        {mechanics.map((mechanic) => (
                                            <option key={mechanic.id} value={mechanic.id}>{mechanic.name}</option>
                                        ))}
                                    </select>
                                    <InputError message={errors.receiving_mechanic_id} />
                                </div>
                                <div>
                                    <label htmlFor="entry_at" className="mb-1 block text-sm">Fecha y hora de entrada</label>
                                    <div className="space-y-2">
                                        <input ref={entryAtRef} id="entry_at" name="entry_at" type="datetime-local" step={60} defaultValue={report.entry_at ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                        <div className="flex gap-2">
                                            <Button type="button" size="sm" variant="outline" onClick={() => setNow(entryAtRef)}>Ahora</Button>
                                            <Button type="button" size="sm" variant="outline" onClick={() => addMinutes(entryAtRef, 15)}>+15 min</Button>
                                        </div>
                                    </div>
                                    <InputError message={errors.entry_at} />
                                </div>
                                <div>
                                    <label htmlFor="exit_at" className="mb-1 block text-sm">Fecha y hora de salida</label>
                                    <div className="space-y-2">
                                        <input ref={exitAtRef} id="exit_at" name="exit_at" type="datetime-local" step={60} defaultValue={report.exit_at ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                        <div className="flex gap-2">
                                            <Button type="button" size="sm" variant="outline" onClick={() => setNow(exitAtRef)}>Ahora</Button>
                                            <Button type="button" size="sm" variant="outline" onClick={() => addMinutes(exitAtRef, 15)}>+15 min</Button>
                                        </div>
                                    </div>
                                    <InputError message={errors.exit_at} />
                                </div>
                            </div>

                            <div>
                                <label htmlFor="reported_issue" className="mb-1 block text-sm">Falla que reporta el chofer</label>
                                <textarea id="reported_issue" name="reported_issue" rows={3} defaultValue={report.reported_issue ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                <InputError message={errors.reported_issue} />
                            </div>

                            <div>
                                <label htmlFor="revision" className="mb-1 block text-sm">Revision</label>
                                <textarea id="revision" name="revision" rows={3} defaultValue={report.revision ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                <InputError message={errors.revision} />
                            </div>

                            <div>
                                <label htmlFor="observations" className="mb-1 block text-sm">Observaciones</label>
                                <textarea id="observations" name="observations" rows={3} defaultValue={report.observations ?? ''} className="w-full rounded-md border border-input px-3 py-2 text-sm" />
                                <InputError message={errors.observations} />
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    <Save />
                                    Actualizar
                                </Button>
                                <Button asChild type="button" variant="outline">
                                    <Link href="/mobile-repair-reports">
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
