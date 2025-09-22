<script setup lang="ts">
import Table from '@/components/Table.vue';
import DialogModalForm from '@/components/members/DialogModalForm.vue';
import DialogTableActions from '@/components/members/DialogTableActions.vue';
import { getMemberBreadcrumbs } from '@/components/members/helpers';
import AppLayout from '@/layouts/AppLayout.vue';
import MembersLayout from '@/layouts/members/Layout.vue';
import { Head } from '@inertiajs/vue3';
import { h, reactive, watch } from 'vue';

import { router } from '@inertiajs/vue3';
import { pickBy, throttle } from 'lodash';

const { member, data } = defineProps({
    member: Object,
    data: Object,
});

const breadcrumbs = getMemberBreadcrumbs('Dialog', route('members.show.dialog', member?.id), member);
const title = `${member?.first_name} ${member?.last_name} - Dialog`;

const form = reactive({});
const updateFilter = (key: string, val: string | number | null) => (form[key] = val);
const throttledFetch = throttle(() => router.get(route('members.show.dialog', member?.id), pickBy(form), { preserveState: true }), 100);
watch(form, () => throttledFetch(), { deep: true });

const columns = [
    { key: 'date', label: 'Date' },
    { key: 'type', label: 'Type' },
    { key: 'edited_by', label: 'Edited By' },
    { key: 'follow_up_date', label: 'Follow Up Date' },
    { key: 'followed_up_by', label: 'Followed Up By' },
    { key: 'goal', label: 'Goal' },
    { key: 'discussion', label: 'Discussion', sortable: false },
    {
        key: 'actions',
        label: 'Actions',
        sortable: false,
        cell: (row) => h(DialogTableActions, { data: row }),
    },
];
</script>

<template>
    <Head :title="title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MembersLayout :id="member?.id">
            <div class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
                <Table
                    :data="data"
                    :columns="columns"
                    @update:search="(val) => updateFilter('search', val)"
                    @update:per_page="(val) => updateFilter('per_page', val)"
                    @update:order_by="(val) => updateFilter('order_by', val)"
                    @update:order_direction="(val) => updateFilter('order_direction', val)"
                >
                    <template v-slot:buttons>
                        <DialogModalForm :member_id="member?.id" />
                    </template>
                </Table>
            </div>
        </MembersLayout>
    </AppLayout>
</template>
