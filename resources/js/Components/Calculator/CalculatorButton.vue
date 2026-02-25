<script setup>
const props = defineProps({
    label: { type: String, required: true },
    value: { type: String, default: '' },
    variant: { type: String, default: 'default' },
})

const emit = defineEmits(['press'])

const emitValue = props.value || props.label

const variantClasses = {
    default: 'bg-gray-100 text-gray-900 hover:bg-gray-200 active:bg-gray-300',
    operator: 'bg-blue-100 text-blue-800 hover:bg-blue-200 active:bg-blue-300',
    function: 'bg-purple-100 text-purple-800 hover:bg-purple-200 active:bg-purple-300',
    action: 'bg-gray-200 text-gray-600 hover:bg-gray-300 active:bg-gray-400',
    primary: 'bg-blue-600 text-white hover:bg-blue-700 active:bg-blue-800',
    destructive: 'bg-red-100 text-red-700 hover:bg-red-200 active:bg-red-300',
}
</script>

<template>
    <button
        type="button"
        class="flex items-center justify-center rounded-lg p-4 text-lg font-semibold transition-colors duration-100 focus:outline-none focus:ring-2 focus:ring-blue-400 focus:ring-offset-1"
        :class="variantClasses[variant] || variantClasses.default"
        @click="emit('press', emitValue)"
    >
        {{ label }}
    </button>
</template>
