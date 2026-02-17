import { Link } from '@inertiajs/react';

type PaginationLink = {
    url: string | null;
    label: string;
    active: boolean;
};

export default function PaginationLinks({ links }: { links: PaginationLink[] }) {
    const translateLabel = (label: string): string => {
        if (label.includes('Previous') || label.includes('&laquo;')) {
            return 'Anterior';
        }

        if (label.includes('Next') || label.includes('&raquo;')) {
            return 'Siguiente';
        }

        return label;
    };

    return (
        <div className="mt-6 flex flex-wrap gap-2">
            {links.map((link, index) => (
                <Link
                    key={`${translateLabel(link.label)}-${index}`}
                    href={link.url ?? '#'}
                    preserveScroll
                    className={`rounded border px-3 py-1 text-sm ${
                        link.active ? 'border-primary bg-primary text-primary-foreground' : 'border-border'
                    } ${!link.url ? 'pointer-events-none opacity-40' : ''}`}
                    dangerouslySetInnerHTML={{ __html: translateLabel(link.label) }}
                />
            ))}
        </div>
    );
}
