<script setup lang="ts">
import AppSidebar from '@/components/AppSidebar.vue';
import AppSidebarHeader from '@/components/AppSidebarHeader.vue';
import { SidebarInset, SidebarProvider } from '@/components/ui/sidebar';
import { Toaster } from '@/components/ui/sonner';
import type { BreadcrumbItemType, SharedData } from '@/types';
import { usePage } from '@inertiajs/vue3';

interface Props {
    breadcrumbs?: BreadcrumbItemType[];
}

withDefaults(defineProps<Props>(), {
    breadcrumbs: () => [],
});

const isOpen = usePage<SharedData>().props.sidebarOpen;
</script>

<template>
    <SidebarProvider :default-open="isOpen">
        <Toaster />
        <AppSidebar />

        <SidebarInset>
            <AppSidebarHeader :breadcrumbs="breadcrumbs" />
            <slot />
        </SidebarInset>
    </SidebarProvider>
</template>
