<script setup>
import { Head, Link } from '@inertiajs/vue3';
import GuestLayout from '@/Layouts/GuestLayout.vue';
</script>

<template>
  <Head title="Welcome" />
  <GuestLayout welcome>
    <p class="mb-6 text-slate-700">Your planner, journal, and focus timer.</p>
    <div class="grid gap-3 sm:grid-cols-2">
      <Link :href="route('login')" class="guest-primary">Log in</Link>
      <Link :href="route('register')" class="guest-secondary">Create account</Link>
    </div>
  </GuestLayout>
</template>
