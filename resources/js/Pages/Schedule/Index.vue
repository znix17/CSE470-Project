<script setup>
import { Head, Link } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'

defineProps({
  schedules: Array,
})
</script>

<template>
  <Head title="My Schedules" />

  <AuthenticatedLayout>
    <div class="py-10">
      <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

        <div class="flex items-center justify-between mb-6">
          <h1 class="text-2xl font-bold text-gray-900">My Schedules</h1>

          <Link
            href="/schedule/create"
            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition"
          >
            + Create Schedule
          </Link>
        </div>

        <div v-if="schedules.length === 0" class="text-gray-500 text-center py-12">
          You haven’t created any schedules yet.
        </div>

        <div v-else class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
          <Link
            v-for="schedule in schedules"
            :key="schedule.id"
            :href="`/schedule/${schedule.id}`"
            class="block bg-white rounded-xl shadow-sm border border-gray-100 p-6 hover:shadow-md transition"
          >
            <h2 class="text-lg font-semibold text-gray-800">
              {{ schedule.title }}
            </h2>

            <p class="text-sm text-gray-500 mt-2">
              Created {{ new Date(schedule.created_at).toLocaleDateString() }}
            </p>
          </Link>
        </div>

      </div>
    </div>
  </AuthenticatedLayout>
</template>

