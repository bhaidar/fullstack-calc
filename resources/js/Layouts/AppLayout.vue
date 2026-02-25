<script setup>
import { Head } from '@inertiajs/vue3';
</script>

<template>
    <div>
        <Head title="Calculator" />

        <div class="min-h-screen bg-gray-100">
            <header class="bg-white shadow">
                <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
                    <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                        Calculator
                    </h1>
                </div>
            </header>

            <main class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
                <slot />
            </main>
        </div>
    </div>
</template>
