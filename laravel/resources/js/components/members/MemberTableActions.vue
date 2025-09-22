<script setup lang="ts">
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components//ui/dropdown-menu';
import { Button } from '@/components/ui/button';
import { Link } from '@inertiajs/vue3';
import { ChevronsUpDown } from 'lucide-vue-next';
import { getMemberTabs } from './helpers';

const { id } = defineProps({
    id: Number,
});

const tabs = getMemberTabs(id);
</script>

<template>
    <div class="flex gap-2">
        <div className="flex items-center">
            <Link :href="route('members.show', id)">
                <Button variant="outline" class="rounded-r-none">View</Button>
            </Link>
            <DropdownMenu>
                <DropdownMenuTrigger asChild>
                    <Button variant="outline" class="rounded-l-none border-l-0 px-2">
                        <ChevronsUpDown />
                    </Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent>
                    <DropdownMenuItem v-for="(tab, key) in tabs" :key="key" class="p-0">
                        <Link :href="tab.href ?? '#'" class="flex w-full items-center justify-between p-1.5">
                            {{ tab.label }}
                        </Link>
                    </DropdownMenuItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
        <Link :href="route('members.destroy', id)" as="button" method="delete">
            <Button variant="destructive">Delete</Button>
        </Link>
    </div>
</template>
