<script setup>
import { Head, Link, router } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps({
  schedule: Object,
})

const isEditing = ref(false)
const title = ref(props.schedule.title)
const originalTitle = ref(props.schedule.title)

const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']

const timeSlots = [
  { start: '8:00 AM', end: '10:50 AM' },
  { start: '11:00 AM', end: '1:50 PM' },
  { start: '3:30 PM', end: '4:50 PM' },
]

const grid = ref({})

props.schedule.slots.forEach(slot => {
  grid.value[`${slot.day}-${slot.start_time}`] = slot.label
})

function getSlot(day, start) {
  return grid.value[`${day}-${start}`]
}

function save() {
  const slots = []

  for (const key in grid.value) {
    if (!grid.value[key]) continue

    const [day, start_time] = key.split('-')
    const end_time = timeSlots.find(s => s.start === start_time)?.end

    slots.push({
      day,
      start_time,
      end_time,
      label: grid.value[key],
    })
  }

  router.put(`/schedule/${props.schedule.id}`, {
    title: title.value,
    slots,
  }, {
    onSuccess: () => {
      isEditing.value = false
      router.visit('/schedule')
    }
  })
}

function cancelEdit() {
  title.value = originalTitle.value
  isEditing.value = false
}

function destroySchedule() {
  if (!confirm('Delete this schedule permanently?')) return

  router.delete(`/schedule/${props.schedule.id}`, {
    onSuccess: () => router.visit('/schedule')
  })
}
</script>

<template>
  <Head :title="title" />

  <div class="py-12 max-w-7xl mx-auto">
    <div class="bg-white p-6 rounded shadow">

      <!-- Back -->
      <div class="mb-4">
        <Link href="/schedule" class="text-sm text-indigo-600 hover:underline">
          ← Back to schedules
        </Link>
      </div>

      <!-- Header -->
      <div class="flex justify-between items-center mb-6">
        <input
          v-if="isEditing"
          v-model="title"
          class="text-2xl font-bold border-b focus:outline-none"
        />
        <h1 v-else class="text-2xl font-bold">{{ title }}</h1>

        <div class="space-x-3">
          <button
            v-if="!isEditing"
            @click="isEditing = true"
            class="px-4 py-2 bg-indigo-600 text-white rounded"
          >
            Edit
          </button>

          <button
            v-if="isEditing"
            @click="save"
            class="px-4 py-2 bg-green-600 text-white rounded"
          >
            Save
          </button>

          <button
            v-if="isEditing"
            @click="cancelEdit"
            class="px-4 py-2 bg-gray-300 rounded"
          >
            Cancel
          </button>

          <button
            @click="destroySchedule"
            class="px-4 py-2 bg-red-600 text-white rounded"
          >
            Delete
          </button>
        </div>
      </div>

      <!-- Grid -->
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

            <td
              v-for="day in days"
              :key="day"
              class="border p-3 text-center"
            >
              <input
                v-if="isEditing"
                v-model="grid[`${day}-${slot.start}`]"
                class="w-full text-center border rounded"
              />
              <span v-else>
                {{ getSlot(day, slot.start) || '—' }}
              </span>
            </td>
          </tr>
        </tbody>
      </table>

    </div>
  </div>
</template>
