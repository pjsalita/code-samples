<script setup lang="ts">
import { Button } from '@/components/ui/button';

import { DropdownMenu, DropdownMenuCheckboxItem, DropdownMenuContent, DropdownMenuTrigger } from '@/components/ui/dropdown-menu';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Table, TableBody, TableCell, TableHead, TableHeader, TableRow } from '@/components/ui/table';
import { getNestedValue } from '@/lib/utils';
import { Link } from '@inertiajs/vue3';
import { ArrowDown, ArrowUp, Settings2 } from 'lucide-vue-next';
import { ref } from 'vue';
import SearchFilter from './SearchFilter.vue';

const { data, columns } = defineProps<{
    filters?: any;
    data: any;
    columns: any;
}>();

const emit = defineEmits<{
    (e: 'update:search', value: string): void;
    (e: 'update:per_page', value: number): void;
    (e: 'update:order_by', value: string | null): void;
    (e: 'update:order_direction', value: 'asc' | 'desc' | null): void;
}>();

const finalColumns = ref(
    columns.map((column: any) => ({
        ...column,
        visible: true,
        sortable: column.sortable ?? true,
    })),
);

const currentSort = ref<{ key: string; direction: 'asc' | 'desc' } | null>(null);

const handleSort = (column: any) => {
    if (!column.sortable) return;

    if (!currentSort.value || currentSort.value.key !== column.key) {
        currentSort.value = { key: column.key, direction: 'asc' };
    } else if (currentSort.value.direction === 'asc') {
        currentSort.value.direction = 'desc';
    } else {
        currentSort.value = null;
    }

    emit('update:order_by', currentSort.value?.key ?? null);
    emit('update:order_direction', currentSort.value?.direction ?? null);
};

const getSortIcon = (column: any) => {
    if (!column.sortable) return null;
    if (!currentSort.value || currentSort.value.key !== column.key) return null;
    return currentSort.value.direction === 'asc' ? ArrowUp : ArrowDown;
};
</script>

<template>
    <div class="w-full">
        <div class="flex items-center gap-2 py-4">
            <slot name="buttons" />
            <SearchFilter v-if="filters" :filters="filters" @input="(e) => emit('update:search', e.target.value)" />

            <DropdownMenu>
                <DropdownMenuTrigger as-child>
                    <Button variant="outline" class="ml-auto"><Settings2 class="mr-2 h-4 w-4" /> Columns</Button>
                </DropdownMenuTrigger>
                <DropdownMenuContent align="end">
                    <DropdownMenuCheckboxItem
                        v-for="column in finalColumns"
                        :key="column.key"
                        class="capitalize"
                        :model-value="column.visible"
                        @update:model-value="(value) => (column.visible = value)"
                    >
                        {{ column.label }}
                    </DropdownMenuCheckboxItem>
                </DropdownMenuContent>
            </DropdownMenu>
        </div>
        <div class="rounded-md border">
            <Table>
                <TableHeader>
                    <TableRow>
                        <template v-for="column in finalColumns" :key="column.key">
                            <TableHead v-if="column.visible">
                                <Button
                                    v-if="column.sortable"
                                    variant="ghost"
                                    class="flex items-center gap-1 !px-1"
                                    :class="{ 'cursor-pointer': column.sortable, 'cursor-default': !column.sortable }"
                                    @click="handleSort(column)"
                                >
                                    {{ column.label }}
                                    <component
                                        v-if="column.sortable"
                                        :is="getSortIcon(column)"
                                        class="h-4 w-4"
                                        :class="currentSort?.key === column.key ? 'text-primary' : 'text-muted-foreground'"
                                    />
                                </Button>
                                <span v-else>{{ column.label }}</span>
                            </TableHead>
                        </template>
                    </TableRow>
                </TableHeader>

                <TableBody>
                    <template v-if="data?.data.length">
                        <TableRow v-for="item in data?.data" :key="item.id">
                            <template v-for="column in finalColumns" :key="column.key">
                                <TableCell v-if="column.visible">
                                    <template v-if="column.cell">
                                        <component :is="column.cell(item)"></component>
                                    </template>
                                    <template v-else>
                                        {{ getNestedValue(item, column.key) }}
                                    </template>
                                </TableCell>
                            </template>
                        </TableRow>
                    </template>
                    <TableRow v-else>
                        <TableCell :colspan="columns.length" class="h-24 text-center"> No results. </TableCell>
                    </TableRow>
                </TableBody>
            </Table>
        </div>

        <div class="flex items-center justify-between space-x-2 py-4">
            <div class="text-muted-foreground text-sm">Showing {{ data?.from }} to {{ data?.to }} out of {{ data?.total }}</div>

            <div v-if="data?.links?.length > 3" class="flex flex-wrap items-center gap-0.5">
                <Button v-if="data?.current_page === 1" variant="outline" disabled>&laquo;</Button>
                <Link v-else :href="data?.first_page_url" preserve-scroll>
                    <Button variant="outline">&laquo;</Button>
                </Link>

                <template v-for="(link, key) in data?.links">
                    <Button v-if="link.url === null" :key="key" variant="outline" v-html="link.label" disabled />
                    <Link v-else :key="`link-${key}`" :href="link.url" preserve-scroll>
                        <Button :variant="link.active ? 'default' : 'outline'" v-html="link.label" />
                    </Link>
                </template>

                <Button v-if="data?.current_page === data?.last_page" variant="outline" disabled>&raquo;</Button>
                <Link v-else :href="data?.last_page_url" preserve-scroll>
                    <Button variant="outline">&raquo;</Button>
                </Link>
            </div>

            <div class="text-muted-foreground flex items-center space-x-2">
                <p class="text-sm font-medium">Rows per page</p>
                <Select :model-value="data?.per_page" @update:model-value="(value) => emit('update:per_page', Number(value))">
                    <SelectTrigger class="h-8 w-[80px]">
                        <SelectValue :placeholder="`${data?.per_page}`" />
                    </SelectTrigger>
                    <SelectContent side="top">
                        <SelectItem v-for="pageSize in [10, 20, 30, 40, 50, 100]" :key="pageSize" :value="`${pageSize}`">
                            {{ pageSize }}
                        </SelectItem>
                    </SelectContent>
                </Select>
            </div>
        </div>
    </div>
</template>
