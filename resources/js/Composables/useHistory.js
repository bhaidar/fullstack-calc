import { ref, watch } from 'vue'
import { router, usePage } from '@inertiajs/vue3'

export function useHistory(initialCalculations) {
    const calculations = ref(initialCalculations)

    watch(() => usePage().props.calculations, (fresh) => {
        if (fresh) {
            calculations.value = fresh
        }
    })

    function remove(id) {
        calculations.value = calculations.value.filter(c => c.id !== id)

        router.delete(`/calculations/${id}`, {
            preserveScroll: true,
        })
    }

    function clearAll() {
        calculations.value = []

        router.delete('/calculations', {
            preserveScroll: true,
        })
    }

    return { calculations, remove, clearAll }
}
