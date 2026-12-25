<script setup>
import { Link } from '@inertiajs/vue3';
import logo from '@/assets/logo.svg';
defineProps({ welcome: Boolean });
</script>

<template>
  <main class="guest-shell flex min-h-screen flex-col items-center justify-center bg-gradient-to-br from-indigo-50 via-violet-50 to-rose-100 px-4 py-8">
    <section class="w-full max-w-md rounded-3xl border border-violet-200 bg-white p-5 text-slate-900 shadow-sm sm:p-8">
      <h1 v-if="welcome" class="mb-6 flex items-center gap-3 font-serif text-4xl text-violet-950">
        <img :src="logo" alt="" width="44" height="44" />LifeSync
      </h1>
      <Link v-else href="/" class="mb-6 inline-flex min-h-11 items-center gap-2 font-serif text-xl text-violet-950" aria-label="LifeSync home">
        <img :src="logo" alt="" width="32" height="32" />LifeSync
      </Link>
      <slot />
    </section>
  </main>
</template>

<style>
.guest-shell :is(a, button, input):focus-visible { @apply outline outline-2 outline-offset-2 outline-violet-700; }
.guest-primary, .guest-secondary { @apply flex min-h-11 w-full items-center justify-center gap-2 rounded-xl px-4 py-2 font-semibold; }
.guest-primary { @apply bg-violet-200 text-violet-950 hover:bg-violet-300 disabled:opacity-60; }
.guest-secondary { @apply border border-violet-200 bg-violet-50 text-violet-950 hover:bg-violet-100; }
.guest-link { @apply inline-flex min-h-11 items-center text-sm font-medium text-violet-800 underline underline-offset-4; }
</style>
