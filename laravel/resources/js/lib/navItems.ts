import CreateMemberModal from '@/components/members/CreateMemberModal.vue';
import { type NavItem } from '@/types';
import { FileChartColumn, LayoutGrid, List, NotebookText, Send, Users } from 'lucide-vue-next';

export const navItems: NavItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
        icon: LayoutGrid,
    },
    {
        title: 'Members',
        href: '/members',
        icon: Users,
    },
    {
        title: 'Accounting',
        href: '/accounting',
        icon: NotebookText,
    },
    {
        title: 'Bios & Lists',
        href: '/bios-and-lists',
        icon: List,
    },
    {
        title: 'Reports',
        href: '/reports',
        icon: FileChartColumn,
    },
    {
        title: 'Send Email',
        href: '/send-email',
        icon: Send,
    },
];

export const footerNavItems: NavItem[] = [
    {
        title: 'Add Record',
        component: CreateMemberModal,
    },
];
