<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FocusTimer from '@/Components/FocusTimer.vue';
defineProps({ completedCount: Number });
</script>

<template>
  <Head title="Focus" />
  <AuthenticatedLayout>
    <div class="page-shell max-w-xl"><FocusTimer :completed-count="completedCount" /></div>
  </AuthenticatedLayout>
</template>
