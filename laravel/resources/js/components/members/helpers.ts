export const getMemberBreadcrumbs = (title: string, href: string, data: any) => {
    return [
        {
            title: 'Members',
            href: route('members.index'),
        },
        {
            title: `${data?.first_name} ${data?.last_name}`,
            href: route('members.show', data?.id),
        },
        {
            title,
            href,
            options: [
                {
                    title: 'Information',
                    href: route('members.show.info', data?.id),
                },
                {
                    title: 'Attendance',
                    href: route('members.show.attendance', data?.id),
                },
                {
                    title: 'Bio',
                    href: route('members.show.bio', data?.id),
                },
                {
                    title: 'Membership',
                    href: route('members.show.membership', data?.id),
                },
                {
                    title: 'Prospect',
                    href: route('members.show.prospect', data?.id),
                },
                {
                    title: 'Email',
                    href: route('members.show.email', data?.id),
                },
                {
                    title: 'Dialog',
                    href: route('members.show.dialog', data?.id),
                },
                {
                    title: 'Notes',
                    href: route('members.show.notes', data?.id),
                },
                {
                    title: 'Checklist',
                    href: route('members.show.checklist', data?.id),
                },
            ],
        },
    ];
};

export const getMemberTabs = (id: number) => {
    return [
        { href: route('members.show.info', id), label: 'Information' },
        { href: route('members.show.attendance', id), label: 'Attendance' },
        { href: route('members.show.bio', id), label: 'Bio' },
        { href: route('members.show.membership', id), label: 'Membership' },
        { href: route('members.show.prospect', id), label: 'Prospect' },
        { href: route('members.show.email', id), label: 'Email' },
        { href: route('members.show.dialog', id), label: 'Dialog' },
        { href: route('members.show.notes', id), label: 'Notes' },
        { href: route('members.show.checklist', id), label: 'Checklist' },
    ];
};
