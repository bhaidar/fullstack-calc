<script setup>
import { TransitionGroup } from 'vue'
import TickerTapeRow from './TickerTapeRow.vue'

defineProps({
    calculations: { type: Array, default: () => [] },
})

const emit = defineEmits(['delete', 'clearAll'])
</script>

<template>
    <div class="flex h-full flex-col overflow-hidden rounded-xl bg-white shadow-lg">
        <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3">
            <h2 class="text-sm font-semibold text-gray-700">History</h2>
            <button
                v-if="calculations.length > 0"
                type="button"
                class="rounded px-2 py-1 text-xs font-medium text-red-600 transition-colors hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-red-300"
                @click="emit('clearAll')"
            >
                Clear All
            </button>
        </div>

        <div class="max-h-[500px] flex-1 overflow-y-auto">
            <div v-if="calculations.length === 0" class="flex h-32 items-center justify-center">
                <p class="text-sm text-gray-400">No calculations yet</p>
            </div>
            <TransitionGroup
                v-else
                tag="div"
                enter-active-class="transition-all duration-200 ease-out"
                enter-from-class="-translate-y-2 opacity-0"
                enter-to-class="translate-y-0 opacity-100"
                leave-active-class="transition-all duration-150 ease-in"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
                move-class="transition-transform duration-200"
            >
                <TickerTapeRow
                    v-for="calc in calculations"
                    :key="calc.id"
                    :calculation="calc"
                    @delete="(id) => emit('delete', id)"
                />
            </TransitionGroup>
        </div>
    </div>
</template>
