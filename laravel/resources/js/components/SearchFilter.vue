<script setup lang="ts">
import { Input } from '@/components/ui/input';

const { filters } = defineProps<{
    filters: {
        search: string;
    };
}>();
</script>

<template>
    <Input class="max-w-sm" placeholder="Search..." :model-value="filters.search" />
</template>
