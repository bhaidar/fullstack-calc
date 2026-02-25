<script setup>
defineProps({
    expression: { type: String, default: '' },
    result: { type: [String, Number], default: null },
    error: { type: String, default: null },
})
</script>

<template>
    <div class="rounded-t-xl bg-gray-900 p-5">
        <div class="mb-2 flex h-6 items-center justify-end overflow-x-auto text-sm text-gray-400">
            <span class="whitespace-nowrap font-mono">{{ expression || '' }}</span>
        </div>
        <div class="flex h-10 items-center justify-end">
            <span
                v-if="error"
                class="truncate text-lg font-medium text-red-400"
            >
                {{ error }}
            </span>
            <span
                v-else
                class="truncate font-mono text-3xl font-bold text-white"
            >
                {{ result ?? '0' }}
            </span>
        </div>
    </div>
</template>
