import { ref } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

const operators = ['+', '-', '*', '/', '^']

function formatResult(value) {
    return parseFloat(value).toString()
}

export function useCalculator() {
    const expression = ref('')
    const result = ref(null)
    const error = ref(null)
    const hasResult = ref(false)

    function append(value) {
        if (value === 'backspace') {
            backspace()
            return
        }

        error.value = null

        if (hasResult.value) {
            hasResult.value = false

            if (operators.includes(value)) {
                expression.value = formatResult(result.value) + value
            } else {
                expression.value = value
            }

            result.value = null
            return
        }

        expression.value += value
    }

    function backspace() {
        expression.value = expression.value.slice(0, -1)
    }

    function clear() {
        expression.value = ''
        result.value = null
        error.value = null
        hasResult.value = false
    }

    function submit() {
        if (!expression.value.trim()) {
            return
        }

        router.post('/calculations', { expression: expression.value }, {
            preserveScroll: true,
            preserveState: true,
            onSuccess: () => {
                const flash = usePage().props.flash
                if (flash?.result !== undefined && flash?.result !== null) {
                    result.value = formatResult(flash.result)
                    error.value = null
                    expression.value = ''
                    hasResult.value = true
                }
            },
            onError: (errors) => {
                if (errors.expression) {
                    error.value = errors.expression
                }
            },
        })
    }

    return { expression, result, error, append, backspace, clear, submit }
}
