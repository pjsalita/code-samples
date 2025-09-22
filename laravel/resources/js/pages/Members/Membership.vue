<script setup lang="ts">
import { getMemberBreadcrumbs } from '@/components/members/helpers';
import AppLayout from '@/layouts/AppLayout.vue';
import MembersLayout from '@/layouts/members/Layout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';

const { data } = defineProps({
    data: Object,
});

const breadcrumbs = getMemberBreadcrumbs('Membership', route('members.show.membership', data?.id), data);

const title = `${data?.first_name} ${data?.last_name} - Membership`;

const form = useForm({
    first_name: '',
    middle_name: '',
    last_name: '',
    email: '',
});

const submit = () => {
    form.post(route('members.update'), {
        onSuccess: () => {
            toast('Member updated', {
                description: 'Description',
                action: { label: 'Dismiss' },
            });
        },
    });
};
</script>

<template>
    <Head :title="title" />

    <AppLayout :breadcrumbs="breadcrumbs">
        <MembersLayout :id="data?.id">
            <form @submit.prevent="submit" class="flex h-full flex-1 flex-col gap-4 rounded-xl p-4">
                {{ title }}
            </form>
        </MembersLayout>
    </AppLayout>
</template>
