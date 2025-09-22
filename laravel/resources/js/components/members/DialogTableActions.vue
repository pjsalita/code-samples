<script setup lang="ts">
import { Button } from '@/components/ui/button';
import { Link } from '@inertiajs/vue3';
import DialogModalForm from './DialogModalForm.vue';

const { data } = defineProps({
    data: Object,
});
</script>

<template>
    <div class="flex gap-2">
        <DialogModalForm :member_id="data?.member_id" label="Edit" :data="data" />
        <Link :href="route('dialogs.destroy', data?.id)" as="button" method="delete">
            <Button variant="destructive">Delete</Button>
        </Link>
    </div>
</template>
