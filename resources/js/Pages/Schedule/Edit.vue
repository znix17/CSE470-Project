<script setup>
import { Head, router } from '@inertiajs/vue3'
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue'
import { ref } from 'vue'

const props = defineProps({
  schedule: Object,
})

const title = ref(props.schedule.title)
const days = ['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday']

const timeSlots = [
  { start: '8:00 AM', end: '10:50 AM' },
  { start: '11:00 AM', end: '1:50 PM' },
  { start: '12:30 PM', end: '1:50 PM' },
  { start: '3:30 PM', end: '4:50 PM' },
]

const grid = ref({})

// Fill existing slots
props.schedule.slots.forEach(s => {
  grid.value[`${s.day}-${s.start_time}`] = s.label
})

function save() {
  const slots = []

  for (const key in grid.value) {
    if (!grid.value[key]) continue
    const [day, start_time] = key.split('-')
    const slot = timeSlots.find(t => t.start === start_time)

    slots.push({
      day,
      start_time,
      end_time: slot.end,
      label: grid.value[key],
    })
  }

  router.put(`/schedule/${props.schedule.id}`, {
    title: title.value,
    slots,
  })
}
</script>

<template>
  <Head title="Edit Schedule" />

  <AuthenticatedLayout>
    <div class="py-12 max-w-7xl mx-auto">
      <h1 class="text-2xl font-bold mb-4">Edit Schedule</h1>

      <input
        v-model="title"
        class="mb-6 text-lg font-medium w-full max-w-md border-none focus:ring-0"
      />

      <!-- same table as create.vue -->

      <button
        @click="save"
        class="mt-6 px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700"
      >
        Update Schedule
      </button>
    </div>
  </AuthenticatedLayout>
</template>
