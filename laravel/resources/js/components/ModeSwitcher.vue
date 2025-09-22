<script setup lang="ts">
import Button from '@/components/ui/button/Button.vue';
import { useColorMode } from '@vueuse/core';
import { MoonIcon, SunIcon } from 'lucide-vue-next';

const colorMode = useColorMode();
</script>

<template>
    <Button variant="outline" size="icon" class="group/toggle size-8" @click="colorMode = colorMode === 'light' ? 'dark' : 'light'">
        <SunIcon class="hidden [html.dark_&]:block" />
        <MoonIcon class="hidden [html.light_&]:block" />
        <span class="sr-only">Toggle theme</span>
    </Button>
</template>
