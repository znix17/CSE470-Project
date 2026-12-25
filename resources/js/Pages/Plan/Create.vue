<script setup>
import { Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import MonthlyPlanCalendar from '@/Components/MonthlyPlanCalendar.vue';

defineProps({ plans: Object, currentYear: Number, currentMonth: Number, weeklyGoals: Array });
</script>

<template>
  <Head title="Planner" />
  <AuthenticatedLayout>
    <div class="page-shell">
      <h1 class="page-title mb-5 text-violet-950 dark:text-violet-50">Planner</h1>
      <MonthlyPlanCalendar :plans="plans" :current-year="currentYear" :current-month="currentMonth" :weekly-goals="weeklyGoals" />
    </div>
  </AuthenticatedLayout>
</template>
