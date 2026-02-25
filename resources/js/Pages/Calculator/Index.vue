<script setup>
import { onMounted, onUnmounted } from 'vue'
import AppLayout from '@/Layouts/AppLayout.vue'
import CalculatorShell from '@/Components/Calculator/CalculatorShell.vue'
import TickerTape from '@/Components/Calculator/TickerTape.vue'
import { useCalculator } from '@/Composables/useCalculator'
import { useHistory } from '@/Composables/useHistory'

const props = defineProps({
    calculations: { type: Array, default: () => [] },
})

const { expression, result, error, append, clear, submit } = useCalculator()
const { calculations, remove, clearAll } = useHistory(props.calculations)

const keyMap = {
    '0': '0', '1': '1', '2': '2', '3': '3', '4': '4',
    '5': '5', '6': '6', '7': '7', '8': '8', '9': '9',
    '+': '+', '-': '-', '*': '*', '/': '/',
    '^': '^', '(': '(', ')': ')', '.': '.',
}

function handleKeydown(e) {
    if (e.key in keyMap) {
        append(keyMap[e.key])
    } else if (e.key === 'Enter' || e.key === '=') {
        e.preventDefault()
        submit()
    } else if (e.key === 'Backspace') {
        append('backspace')
    } else if (e.key === 'Escape' || e.key.toLowerCase() === 'c') {
        clear()
    }
}

onMounted(() => window.addEventListener('keydown', handleKeydown))
onUnmounted(() => window.removeEventListener('keydown', handleKeydown))
</script>

<template>
    <AppLayout>
        <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-2">
            <div class="flex justify-center md:justify-end">
                <CalculatorShell
                    :expression="expression"
                    :result="result"
                    :error="error"
                    @press="append"
                    @submit="submit"
                    @clear="clear"
                />
            </div>
            <div>
                <TickerTape
                    :calculations="calculations"
                    @delete="remove"
                    @clear-all="clearAll"
                />
            </div>
        </div>
    </AppLayout>
</template>
