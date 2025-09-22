<script setup lang="ts">
import Table from '@/components/Table.vue';
import MemberTableActions from '@/components/members/MemberTableActions.vue';
import AppLayout from '@/layouts/AppLayout.vue';
import { type BreadcrumbItem } from '@/types';
import { Head } from '@inertiajs/vue3';
import { h, reactive, watch } from 'vue';

import { router } from '@inertiajs/vue3';
import { pickBy, throttle } from 'lodash';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Members',
        href: route('members.index'),
    },
];

const { filters, data } = defineProps({
    filters: Object,
    data: Object,
});

const form = reactive({ ...(filters || []) });
const updateFilter = (key: string, val: string | number | null) => (form[key] = val);
const throttledFetch = throttle(() => router.get(route('members.index'), pickBy(form), { preserveState: true }), 100);
watch(form, () => throttledFetch(), { deep: true });

const columns = [
    { key: 'first_name', label: 'First Name' },
    { key: 'last_name', label: 'Last Name' },
    { key: 'email', label: 'Email', sortable: false },
    {
        key: 'actions',
        label: 'Actions',
        sortable: false,
        cell: (row) => h(MemberTableActions, { id: row.id }),
    },
];
</script>

<template>
    <Head title="Members" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
            <Table
                :filters="filters"
                :data="data"
                :columns="columns"
                @update:search="(val) => updateFilter('search', val)"
                @update:per_page="(val) => updateFilter('per_page', val)"
                @update:order_by="(val) => updateFilter('order_by', val)"
                @update:order_direction="(val) => updateFilter('order_direction', val)"
            >
            </Table>
        </div>
    </AppLayout>
</template>
