<script setup lang="ts">
import InputError from '@/components/InputError.vue';
import { Button } from '@/components/ui/button';
import { Dialog, DialogClose, DialogDescription, DialogFooter, DialogHeader, DialogScrollContent, DialogTitle } from '@/components/ui/dialog';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Textarea } from '@/components/ui/textarea';
import { cn } from '@/lib/utils';
import { useForm } from '@inertiajs/vue3';
import { Plus } from 'lucide-vue-next';
import { ref, useAttrs } from 'vue';
import { toast } from 'vue-sonner';

import { Calendar } from '@/components/ui/calendar';
import { Popover, PopoverContent, PopoverTrigger } from '@/components/ui/popover';
import { DateFormatter, getLocalTimeZone, parseDate } from '@internationalized/date';
import { CalendarIcon } from 'lucide-vue-next';

const { member_id, data, label } = defineProps<{
    member_id?: Number;
    data?: Object;
    label?: String;
}>();

const attrs = useAttrs();
const isOpen = ref<boolean>(false);
const df = new DateFormatter('en-US', {
    dateStyle: 'long',
});

const form = useForm({
    member_id,
    type: data?.type || '',
    date: data?.date ? parseDate(data?.date) : '',
    edited_by: data?.edited_by || '',
    follow_up_date: data?.follow_up_date ? parseDate(data?.follow_up_date) : '',
    followed_up_by: data?.followed_up_by || '',
    goal: data?.goal || '',
    discussion: data?.discussion || '',
});

const formatDate = (date) => {
    const d = new Date(date);
    const year = d.getFullYear();
    const month = String(d.getMonth() + 1).padStart(2, '0'); // Months are 0-indexed
    const day = String(d.getDate()).padStart(2, '0');
    return `${year}-${month}-${day}`;
};

const submit = () => {
    const method = data?.id ? 'put' : 'post';
    form.transform((data) => ({
        ...data,
        date: data.date ? formatDate(data.date) : '',
        follow_up_date: data.follow_up_date ? formatDate(data.follow_up_date) : '',
    }))[method](data?.id ? route('dialogs.update', data.id) : route('dialogs.store'), {
        preserveState: (page: any) => Object.keys(page.props.errors).length > 0,
        onSuccess: (response: any) => {
            toast(`Dialog ${data?.id ? 'updated' : 'created'}`, {
                action: { label: 'Dismiss' },
            });

            form.reset();
            isOpen.value = false;
        },
    });
};
</script>

<template>
    <Button variant="outline" @click="isOpen = true" v-bind="attrs">
        <Plus />
        <span>{{ label ?? 'New Dialog' }}</span>
    </Button>
    <Dialog :open="isOpen" @update:open="(value: boolean) => (isOpen = value)">
        <DialogScrollContent class="sm:max-w-md">
            <form @submit.prevent="submit">
                <DialogHeader>
                    <DialogTitle>Add New Dialog</DialogTitle>
                    <DialogDescription>Add a new dialog.</DialogDescription>
                </DialogHeader>
                <div class="grid gap-4 py-4">
                    <div class="grid grid-cols-6 gap-2">
                        <Label for="type" class="col-span-2">Type</Label>
                        <div class="col-span-4 grid">
                            <Input id="type" type="text" autofocus :tabindex="1" autocomplete="type" v-model="form.type" placeholder="Type" />
                            <InputError :message="form.errors.type" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="date" class="col-span-2">Date</Label>
                        <div class="col-span-4 grid">
                            <Popover>
                                <PopoverTrigger as-child>
                                    <Button
                                        variant="outline"
                                        :class="cn('w-full justify-start text-left font-normal', !form.date && 'text-muted-foreground')"
                                    >
                                        <CalendarIcon class="mr-2 h-4 w-4" />
                                        {{ form.date ? df.format(form.date.toDate(getLocalTimeZone())) : 'Pick a date' }}
                                    </Button>
                                </PopoverTrigger>
                                <PopoverContent class="w-auto p-0">
                                    <Calendar v-model="form.date" initial-focus />
                                </PopoverContent>
                            </Popover>
                            <InputError :message="form.errors.date" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="edited_by" class="col-span-2">Edited By</Label>
                        <div class="col-span-4 grid">
                            <Input
                                id="edited_by"
                                type="text"
                                autofocus
                                :tabindex="1"
                                autocomplete="edited_by"
                                v-model="form.edited_by"
                                placeholder="Edited By"
                            />
                            <InputError :message="form.errors.edited_by" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="follow_up_date" class="col-span-2">Follow Up Date</Label>
                        <div class="col-span-4 grid">
                            <Popover>
                                <PopoverTrigger as-child>
                                    <Button
                                        variant="outline"
                                        :class="cn('w-full justify-start text-left font-normal', !form.follow_up_date && 'text-muted-foreground')"
                                    >
                                        <CalendarIcon class="mr-2 h-4 w-4" />
                                        {{ form.follow_up_date ? df.format(form.follow_up_date.toDate(getLocalTimeZone())) : 'Pick a date' }}
                                    </Button>
                                </PopoverTrigger>
                                <PopoverContent class="w-auto p-0">
                                    <Calendar v-model="form.follow_up_date" initial-focus />
                                </PopoverContent>
                            </Popover>
                            <InputError :message="form.errors.follow_up_date" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="followed_up_by" class="col-span-2">Followed Up By</Label>
                        <div class="col-span-4 grid">
                            <Input
                                id="followed_up_by"
                                type="text"
                                autofocus
                                :tabindex="1"
                                autocomplete="followed_up_by"
                                v-model="form.followed_up_by"
                                placeholder="Followed Up By"
                            />
                            <InputError :message="form.errors.followed_up_by" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="goal" class="col-span-2">Goal</Label>
                        <div class="col-span-4 grid">
                            <Input id="goal" type="text" autofocus :tabindex="1" autocomplete="goal" v-model="form.goal" placeholder="Goal" />
                            <InputError :message="form.errors.goal" />
                        </div>
                    </div>

                    <div class="grid grid-cols-6 gap-2">
                        <Label for="discussion" class="col-span-2">Discussion</Label>
                        <div class="col-span-4 grid">
                            <Textarea id="discussion" v-model="form.discussion" placeholder="Discussion" rows="4" />
                            <InputError :message="form.errors.discussion" />
                        </div>
                    </div>
                </div>
                <DialogFooter>
                    <DialogClose as-child>
                        <Button type="button" variant="secondary">Cancel</Button>
                    </DialogClose>
                    <Button type="submit" :disabled="form.processing">Add Dialog</Button>
                </DialogFooter>
            </form>
        </DialogScrollContent>
    </Dialog>
</template>
