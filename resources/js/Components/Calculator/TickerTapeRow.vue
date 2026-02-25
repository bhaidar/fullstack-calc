<script setup>
defineProps({
    calculation: { type: Object, required: true },
})

const emit = defineEmits(['delete'])

function timeAgo(dateString) {
    const seconds = Math.floor((Date.now() - new Date(dateString).getTime()) / 1000)

    if (seconds < 60) return 'just now'
    if (seconds < 3600) return `${Math.floor(seconds / 60)}m ago`
    if (seconds < 86400) return `${Math.floor(seconds / 3600)}h ago`
    return `${Math.floor(seconds / 86400)}d ago`
}
</script>

<template>
    <div class="flex items-center justify-between px-4 py-2.5 odd:bg-white even:bg-gray-50">
        <div class="min-w-0 flex-1">
            <span class="font-mono text-sm text-gray-800">{{ calculation.expression }}</span>
            <span class="text-sm text-gray-400"> = </span>
            <span class="font-mono text-sm font-semibold text-gray-900">{{ parseFloat(calculation.result) }}</span>
        </div>
        <div class="ml-3 flex shrink-0 items-center gap-2">
              <span class="text-xs text-gray-400">{{ timeAgo(calculation.created_at) }}</span>
            <button
                type="button"
                class="rounded p-1 text-gray-300 transition-colors hover:bg-red-50 hover:text-red-500 focus:outline-none focus:ring-2 focus:ring-red-300"
                @click="emit('delete', calculation.id)"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
</template>
