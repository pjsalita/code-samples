<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogClose, DialogDescription, DialogFooter, DialogHeader, DialogScrollContent, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { useForm } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
import { ref, useAttrs } from 'vue';
import { toast } from 'vue-sonner';

const attrs = useAttrs();
const isOpen = ref<boolean>(false);

const form = useForm({
    first_name: '',
    middle_name: '',
    last_name: '',
    email: '',
});

const submit = () => {
    form.post(route('members.store'), {
        preserveState: (page: any) => Object.keys(page.props.errors).length > 0,
        onSuccess: (response: any) => {
            toast('Member created', {
                description: `Member ${response.props.data?.first_name} ${response.props.data?.last_name} is created.`,
                action: { label: 'Dismiss' },
            });

            form.reset();
            isOpen.value = false;
        },
    });
};
</script>

<template>
    <a class="cursor-pointer" @click="isOpen = true" v-bind="attrs">
        <Plus />
        <span>Add Record</span>
    </a>
    <Dialog :open="isOpen" @update:open="(value: boolean) => (isOpen = value)">
        <DialogScrollContent class="sm:max-w-md">
            <form @submit.prevent="submit">
                <DialogHeader>
                    <DialogTitle>Add New Member</DialogTitle>
                    <DialogDescription>Add a new member.</DialogDescription>
                </DialogHeader>
                <div class="grid gap-4 py-4">
                    <div class="grid grid-cols-6 gap-2">
                        <Label for="first_name" class="col-span-2">First Name</Label>
                        <div class="col-span-4 grid">
                            <Input
                                id="first_name"
                                type="text"
                                autofocus
                                :tabindex="1"
                                autocomplete="first_name"
                                v-model="form.first_name"
                                placeholder="First Name"
                            />
                            <InputError :message="form.errors.first_name" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="middle_name" class="col-span-2">Middle Name</Label>
                        <div class="col-span-4 grid">
                            <Input
                                id="middle_name"
                                type="text"
                                autofocus
                                :tabindex="1"
                                autocomplete="middle_name"
                                v-model="form.middle_name"
                                placeholder="Middle Name"
                            />
                            <InputError :message="form.errors.middle_name" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="last_name" class="col-span-2">Last Name</Label>
                        <div class="col-span-4 grid">
                            <Input
                                id="last_name"
                                type="text"
                                autofocus
                                :tabindex="1"
                                autocomplete="last_name"
                                v-model="form.last_name"
                                placeholder="Last Name"
                            />
                            <InputError :message="form.errors.last_name" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="email" class="col-span-2">Email</Label>
                        <div class="col-span-4 grid">
                            <Input id="email" type="email" autofocus :tabindex="1" autocomplete="email" v-model="form.email" placeholder="Email" />
                            <InputError :message="form.errors.email" />
                        </div>
                    </div>
                </div>
                <DialogFooter>
                    <DialogClose as-child>
                        <Button type="button" variant="secondary">Cancel</Button>
                    </DialogClose>
                    <Button type="submit" :disabled="form.processing">Add Member</Button>
                </DialogFooter>
            </form>
        </DialogScrollContent>
    </Dialog>
</template>
