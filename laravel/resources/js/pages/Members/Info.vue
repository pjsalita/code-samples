<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { getMemberBreadcrumbs } from '@/components/members/helpers';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import AppLayout from '@/layouts/AppLayout.vue';
import MembersLayout from '@/layouts/members/Layout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { toast } from 'vue-sonner';

const { data } = defineProps({
    data: Object,
});

const breadcrumbs = getMemberBreadcrumbs('Information', route('members.show.info', data?.id), data);

const title = `${data?.first_name} ${data?.last_name} - Information`;

const form = useForm({
    salutation: data?.salutation || '',
    first_name: data?.first_name || '',
    middle_name: data?.middle_name || '',
    last_name: data?.last_name || '',
    suffix: data?.suffix || '',
    position: data?.position || '',
    company: data?.company || '',
    website: data?.website || '',
    product_service: data?.product_service || '',
    notes: data?.notes || '',
});

const submit = () => {
    form.put(route('members.update', data?.id), {
        onSuccess: () => {
            toast('Member updated', {
                description: 'Member information has been updated successfully',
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
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div class="space-y-4">
                        <div class="grid gap-2">
                            <Label for="salutation">Title/Salutation</Label>
                            <Input id="salutation" type="text" v-model="form.salutation" placeholder="Mr., Mrs., Dr., etc." />
                            <InputError :message="form.errors.salutation" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="first_name">First Name</Label>
                            <Input id="first_name" type="text" required v-model="form.first_name" placeholder="First Name" />
                            <InputError :message="form.errors.first_name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="middle_name">Middle Name</Label>
                            <Input id="middle_name" type="text" v-model="form.middle_name" placeholder="Middle Name" />
                            <InputError :message="form.errors.middle_name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="last_name">Last Name</Label>
                            <Input id="last_name" type="text" required v-model="form.last_name" placeholder="Last Name" />
                            <InputError :message="form.errors.last_name" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="suffix">Suffix</Label>
                            <Input id="suffix" type="text" v-model="form.suffix" placeholder="Jr., Sr., III, etc." />
                            <InputError :message="form.errors.suffix" />
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="grid gap-2">
                            <Label for="position">Position</Label>
                            <Input id="position" type="text" v-model="form.position" placeholder="Position" />
                            <InputError :message="form.errors.position" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="company">Company</Label>
                            <Input id="company" type="text" v-model="form.company" placeholder="Company" />
                            <InputError :message="form.errors.company" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="website">Website</Label>
                            <Input id="website" type="url" v-model="form.website" placeholder="https://example.com" />
                            <InputError :message="form.errors.website" />
                        </div>

                        <div class="grid gap-2">
                            <Label for="product_service">Product/Service</Label>
                            <Input id="product_service" type="text" v-model="form.product_service" placeholder="Product or Service" />
                            <InputError :message="form.errors.product_service" />
                        </div>
                    </div>
                </div>

                <div class="grid gap-2">
                    <Label for="notes">Notes</Label>
                    <Textarea id="notes" v-model="form.notes" placeholder="Additional notes" rows="4" />
                    <InputError :message="form.errors.notes" />
                </div>

                <div class="flex justify-start">
                    <Button type="submit" :disabled="form.processing">Save Changes</Button>
                </div>
            </form>
        </MembersLayout>
    </AppLayout>
</template>
