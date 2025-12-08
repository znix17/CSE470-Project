<template>
    <div class="min-h-screen flex">

        <div class="hidden md:flex w-1/2 items-center justify-center bg-gradient-to-b from-indigo-50 to-white p-12">
            <div class="max-w-md text-center">

                <div class="mb-6 inline-flex items-center justify-center rounded-full bg-white/70 p-4 shadow-sm">
                    <ApplicationLogo class="h-16 w-16" />
                </div>
                <h1 class="text-3xl font-semibold text-slate-800 mb-2">
                    LifeSync
                </h1>

                <p class="text-slate-600 text-sm">
                    plan your day, capture thoughts, and build routines
                </p>

            </div>
        </div>

        <div class="flex w-full md:w-1/2 items-center justify-center p-6 bg-white">
            <div class="w-full max-w-md">
                <slot />
            </div>
        </div>
    </div>
</template>

<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
</script>

<style scoped>
@media (max-width: 767px) {
    .min-h-screen {
        background: linear-gradient(180deg, #f8fafc 0%, #ffffff 60%);
    }
}
</style>
