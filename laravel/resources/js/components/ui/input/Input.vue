<script setup lang="ts">
import type { HTMLAttributes } from 'vue'
import { cn } from '@/lib/utils'
import { useVModel } from '@vueuse/core'
import { ref } from 'vue'
import { Eye, EyeClosed } from 'lucide-vue-next';

defineOptions({
  inheritAttrs: false,
});

const props = defineProps<{
  defaultValue?: string | number
  modelValue?: string | number
  class?: HTMLAttributes['class']
  type?: string
}>()

const emits = defineEmits<{
  (e: 'update:modelValue', payload: string | number): void
}>()

const modelValue = useVModel(props, 'modelValue', emits, {
  passive: true,
  defaultValue: props.defaultValue,
})

const showPassword = ref(false);
const togglePassword = () => showPassword.value = !showPassword.value;
</script>

<template>
  <div class="relative">
    <input
      v-model="modelValue"
      data-slot="input"
      :type="type === 'password' ? (showPassword ? 'text' : 'password') : type"
      :class="cn(
        'file:text-foreground placeholder:text-muted-foreground selection:bg-primary selection:text-primary-foreground dark:bg-input/30 border-input flex h-9 w-full min-w-0 rounded-md border bg-transparent px-3 py-1 text-base shadow-xs transition-[color,box-shadow] outline-none file:inline-flex file:h-7 file:border-0 file:bg-transparent file:text-sm file:font-medium disabled:pointer-events-none disabled:cursor-not-allowed disabled:opacity-50 md:text-sm',
        'focus-visible:border-ring focus-visible:ring-ring/50 focus-visible:ring-[3px]',
        'aria-invalid:ring-destructive/20 dark:aria-invalid:ring-destructive/40 aria-invalid:border-destructive',
        type === 'password' ? 'pr-10' : '',
        props.class,
      )"
      v-bind="$attrs"
    >
    <button
      v-if="type === 'password'"
      type="button"
      class="absolute right-2 top-1/2 -translate-y-1/2 text-muted-foreground hover:text-foreground"
      @click="togglePassword"
    >
      <span class="sr-only">{{ showPassword ? 'Hide' : 'Show' }} password</span>
      <Eye v-if="showPassword"/>
      <EyeClosed v-else/>
    </button>
  </div>
</template>
