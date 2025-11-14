<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import MonthlyPlanCalendar from '@/Components/MonthlyPlanCalendar.vue';

defineProps({
  plans:        { type: Object, default: () => ({}) },
  currentYear:  { type: Number, required: true },
  currentMonth: { type: Number, required: true },
  weeklyGoals:  { type: Array,  default: () => [] }   
});
</script>

<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create Today’s Plan</h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow sm:rounded-lg p-6">
          <MonthlyPlanCalendar
            :plans="plans"
            :current-year="currentYear"
            :current-month="currentMonth"
            :weekly-goals="weeklyGoals"   
          />
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
