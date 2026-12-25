<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
  schedules: Array,
})
</script>

<template>
  <Head title="My Schedules" />

  <AuthenticatedLayout>
    <div class="page-shell">
      <div>

        <div class="page-heading">
          <h1 class="page-title">My Schedules</h1>

          <Link
            href="/schedule/create"
            class="schedule-action"
          >
            <ActionIcon name="calendar" class="mr-1" />Create Schedule
          </Link>
        </div>

        <div v-if="schedules.length === 0" class="surface-card text-center">
          You haven’t created any schedules yet.
        </div>

        <div v-else class="card-grid">
          <Link
            v-for="schedule in schedules"
            :key="schedule.id"
            :href="`/schedule/${schedule.id}`"
            class="surface-card flex flex-col gap-3 hover:border-violet-300 focus-visible:ring-2 focus-visible:ring-violet-500"
          >
            <h2 class="break-words text-lg font-semibold text-gray-800">
              {{ schedule.title }}
            </h2>

            <p class="text-sm text-gray-500 mt-2">
              {{ schedule.slots_count }} weekly {{ schedule.slots_count === 1 ? 'block' : 'blocks' }} · Created {{ new Date(schedule.created_at).toLocaleDateString() }}
            </p>
          </Link>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

