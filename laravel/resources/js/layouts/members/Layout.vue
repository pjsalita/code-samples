<script setup lang="ts">
import { getMemberTabs } from '@/components/members/helpers';
import { Tabs, TabsList, TabsTrigger } from '@/components/ui/tabs';
import { trimDomain } from '@/lib/utils';
import { Link, usePage } from '@inertiajs/vue3';

const { id } = defineProps({
    id: Number,
});

const page = usePage();
const tabs = getMemberTabs(id as number);
const currentTab = tabs.find((tab) => page.url.startsWith(trimDomain(tab.href as string)));
</script>

<template>
    <div class="px-4 py-6">
        <Tabs :default-value="currentTab?.href">
            <TabsList class="w-full">
                <TabsTrigger v-for="(tab, key) in tabs" :key="key" :value="tab.href" class="p-0">
                    <Link :href="tab.href" class="flex h-full w-full items-center justify-center">{{ tab.label }}</Link>
                </TabsTrigger>
            </TabsList>
            <div>
                <slot />
            </div>
        </Tabs>
    </div>
</template>
