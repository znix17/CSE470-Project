<script setup>
import { Head, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref } from 'vue'

const title = ref('Class Schedule')

const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']

const timeSlots = [
  { start: '8:00 AM', end: '9:20 AM' },
  { start: '9:30 AM', end: '10:50 AM' },
  { start: '11:00 AM', end: '12:20 PM' },
  {start: '12:30 PM', end: '1:50 PM'}
]

const grid = ref({})

function saveSchedule() {
  const slots = []

  for (const day of days) {
    for (const slot of timeSlots) {
      const key = `${day}-${slot.start}`
      if (grid.value[key]) {
        slots.push({
          day,
          start_time: slot.start,
          end_time: slot.end,
          label: grid.value[key],
        })
      }
    }
  }

  router.post('/schedule', {
    title: title.value,
    slots
  })
}
</script>

<template>
  <Head title="Create Schedule" />

  <AuthenticatedLayout>
    <div class="py-12 max-w-7xl mx-auto">
      <div class="bg-white p-6 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-4">Create Schedule</h1>

        <input
          v-model="title"
          class="border rounded px-3 py-2 mb-6 w-full max-w-md"
        />

        <table class="w-full border-collapse">
          <thead>
            <tr>
              <th class="border p-3">Time</th>
              <th v-for="d in days" :key="d" class="border p-3">{{ d }}</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="slot in timeSlots" :key="slot.start">
              <td class="border p-3">
                {{ slot.start }} - {{ slot.end }}
              </td>
              <td v-for="day in days" :key="day" class="border p-3">
                <input
                  v-model="grid[`${day}-${slot.start}`]"
                  class="w-full text-center"
                  placeholder=""
                />
              </td>
            </tr>
          </tbody>
        </table>

        <button
          @click="saveSchedule"
          class="mt-6 px-6 py-3 bg-indigo-600 text-white rounded"
        >
          Save Schedule
        </button>
        
        (manual time slot selection feature will be updated soon)
      </div>
    </div>
  </AuthenticatedLayout>
</template>
