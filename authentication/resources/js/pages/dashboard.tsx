import { Head } from '@inertiajs/react';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Calendar, Mail, CheckSquare } from 'lucide-react';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
];

export default function Dashboard() {
    const cards = [
        {
            title: 'Google Calendar',
            description: 'View your upcoming events.',
            href: '/calendar',
            color: 'bg-blue-500 hover:bg-blue-600',
            icon: <Calendar className="w-10 h-10 text-white" />,
        },
        {
            title: 'Gmail Inbox',
            description: 'Check your recent emails.',
            href: '/email',
            color: 'bg-green-500 hover:bg-green-600',
            icon: <Mail className="w-10 h-10 text-white" />,
        },
        {
            title: 'Google Tasks',
            description: 'See your pending to-dos.',
            href: '/todos',
            color: 'bg-yellow-500 hover:bg-yellow-600',
            icon: <CheckSquare className="w-10 h-10 text-white" />,
        },
    ];

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Dashboard" />
            <div className="p-6 space-y-8">
                <h1 className="text-3xl font-bold text-gray-800 dark:text-gray-100">Welcome to your Dashboard</h1>
                <div className="grid gap-6 md:grid-cols-3">
                    {cards.map((card, index) => (
                        <a
                            key={index}
                            href={card.href}
                            className={`flex flex-col items-center justify-center p-6 rounded-xl shadow-lg transform transition-all duration-200 ${card.color} hover:scale-105`}
                        >
                            <div className="mb-4">{card.icon}</div>
                            <h2 className="text-xl font-semibold text-white">{card.title}</h2>
                            <p className="mt-2 text-white/80 text-center">{card.description}</p>
                        </a>
                    ))}
                </div>
            </div>
        </AppLayout>
    );
}
