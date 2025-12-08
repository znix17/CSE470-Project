<script setup>
import { Head, Link } from "@inertiajs/vue3";
import ApplicationLogo from "@/Components/ApplicationLogo.vue";
</script>

<template>
    <Head title="Welcome" />

    <div class="relative min-h-screen overflow-hidden flex items-center justify-center px-6">

        <!--background  -->
        <div class="absolute inset-0 -z-20 bg-gradient-to-br from-indigo-100 via-purple-100 to-pink-100"></div>

        <div class="absolute inset-0 pointer-events-none overflow-hidden -z-10">
            <div
                v-for="n in 25"
                :key="'sparkle-' + n"
                class="sparkle"
                :style="{
                    left: `${Math.random() * 100}%`,
                    top: `${Math.random() * 100}%`,
                    animationDelay: `${Math.random() * 3}s`
                }"
            ></div>
        </div>


        <!-- signup/login -->
        <div class="relative z-10 text-center max-w-2xl">
            <div class="flex flex-col items-center space-y-4 mb-8">
                <ApplicationLogo class="h-16 w-16 text-indigo-700" />
                <h1 class="text-5xl font-bold text-gray-800 tracking-tight drop-shadow-sm">
                    LifeSync
                </h1>
            </div>

            <p class="text-lg text-gray-700 leading-relaxed mb-10">
                Organize, plan, stay focused
            </p>

            <div class="flex justify-center gap-4">
                <Link
                    :href="route('login')"
                    class="px-6 py-3 rounded-xl bg-blue-400 text-black font-medium shadow hover:bg-blue-300 transition"
                >
                    Already have an account?
                </Link>

                <Link
                    :href="route('register')"
                    class="px-6 py-3 rounded-xl bg-purple-400 text-black font-medium shadow hover:bg-purple-300 transition"
                >
                    Create Account
                </Link>
            </div>
        </div>
    </div>
</template>

<style>


/*details*/
.sparkle {
    position: absolute;
    width: 8px;
    height: 8px;
    background: rgba(32, 12, 212, 0.25);
    border-radius: 50%;
    opacity: 0.7;
    animation: sparklePulse 3.0s ease-in-out infinite;
}

@keyframes sparklePulse {
    0%, 100% { transform: scale(0.4); opacity: 0.5; }
    50% { transform: scale(1); opacity: 0.9; }
}


</style>
