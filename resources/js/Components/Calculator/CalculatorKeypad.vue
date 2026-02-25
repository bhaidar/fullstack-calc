<script setup>
import CalculatorButton from './CalculatorButton.vue'

const emit = defineEmits(['press', 'submit', 'clear', 'clearAll'])

const buttons = [
    { label: '√', value: 'sqrt(', variant: 'function' },
    { label: '^', value: '^', variant: 'function' },
    { label: '(', value: '(', variant: 'function' },
    { label: ')', value: ')', variant: 'function' },

    { label: '7', variant: 'default' },
    { label: '8', variant: 'default' },
    { label: '9', variant: 'default' },
    { label: '÷', value: '/', variant: 'operator' },

    { label: '4', variant: 'default' },
    { label: '5', variant: 'default' },
    { label: '6', variant: 'default' },
    { label: '×', value: '*', variant: 'operator' },

    { label: '1', variant: 'default' },
    { label: '2', variant: 'default' },
    { label: '3', variant: 'default' },
    { label: '−', value: '-', variant: 'operator' },

    { label: '0', variant: 'default' },
    { label: '.', variant: 'default' },
    { label: '⌫', value: 'backspace', variant: 'action' },
    { label: '+', value: '+', variant: 'operator' },
]

function handlePress(value) {
    if (value === 'backspace') {
        emit('press', 'backspace')
    } else {
        emit('press', value)
    }
}
</script>

<template>
    <div class="rounded-b-xl bg-gray-50 p-3">
        <div class="grid grid-cols-4 gap-2">
            <CalculatorButton
                v-for="(btn, i) in buttons"
                :key="i"
                :label="btn.label"
                :value="btn.value || btn.label"
                :variant="btn.variant"
                @press="handlePress"
            />

            <CalculatorButton
                label="C"
                variant="destructive"
                class="col-span-2"
                @press="emit('clear')"
            />
            <CalculatorButton
                label="="
                variant="primary"
                class="col-span-2"
                @press="emit('submit')"
            />
        </div>
    </div>
</template>
