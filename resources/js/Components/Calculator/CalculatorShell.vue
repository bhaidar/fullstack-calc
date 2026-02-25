<script setup>
import CalculatorDisplay from './CalculatorDisplay.vue'
import CalculatorKeypad from './CalculatorKeypad.vue'

defineProps({
    expression: { type: String, default: '' },
    result: { type: [String, Number], default: null },
    error: { type: String, default: null },
})

const emit = defineEmits(['press', 'submit', 'clear', 'clearAll'])
</script>

<template>
    <div class="w-full max-w-sm overflow-hidden rounded-xl shadow-lg">
        <CalculatorDisplay
            :expression="expression"
            :result="result"
            :error="error"
        />
        <CalculatorKeypad
            @press="(v) => emit('press', v)"
            @submit="emit('submit')"
            @clear="emit('clear')"
            @clear-all="emit('clearAll')"
        />
    </div>
</template>
