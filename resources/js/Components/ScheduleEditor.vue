<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { weekdays, toInputTime, toScheduleTime } from '@/scheduleTimes';

const props = defineProps({ schedule: Object });
const heading = props.schedule ? 'Edit schedule' : 'Create schedule';
let nextKey = 0;
const form = useForm({
  title: props.schedule?.title ?? 'Class Schedule',
  slots: (props.schedule?.slots ?? []).map(slot => ({
    key: nextKey++, day: slot.day, label: slot.label,
    start: toInputTime(slot.start_time), end: toInputTime(slot.end_time),
  })),
});

function addBlock() {
  form.slots.push({ key: nextKey++, day: weekdays[new Date().getDay()], label: '', start: '09:00', end: '10:00' });
}

function save() {
  form.transform(({ title, slots }) => ({
    title, slots: slots.map(slot => ({
      day: slot.day, label: slot.label,
      start_time: toScheduleTime(slot.start), end_time: toScheduleTime(slot.end),
    })),
  }));
  if (props.schedule) form.put(route('schedule.update', props.schedule.id));
  else form.post('/schedule');
}
</script>

<template>
  <Head :title="heading" />
  <div class="page-shell"><div class="mx-auto max-w-3xl">
    <Link class="schedule-link" :href="schedule ? route('schedule.show', schedule.id) : '/schedule'">← Back to schedule{{ schedule ? '' : 's' }}</Link>
    <form class="surface-card" @submit.prevent="save">
      <h1 class="mb-5 font-serif text-3xl text-violet-950">{{ heading }}</h1>
      <fieldset :disabled="form.processing" class="min-w-0 space-y-4">
        <label class="block">Schedule name<input v-model.trim="form.title" class="schedule-input" required maxlength="255" /></label>
        <fieldset v-for="(slot, index) in form.slots" :key="slot.key" class="min-w-0 rounded-2xl bg-indigo-50 p-4">
          <legend class="sr-only">Block {{ index + 1 }}</legend>
          <label class="block">Activity<input v-model.trim="slot.label" class="schedule-input" required maxlength="255" /></label>
          <div class="mt-3 grid gap-3 min-[420px]:grid-cols-2 sm:grid-cols-3">
            <label class="min-[420px]:col-span-2 sm:col-span-1">Day<select v-model="slot.day" class="schedule-input"><option v-for="day in weekdays" :key="day">{{ day }}</option></select></label>
            <label>Starts<input v-model="slot.start" class="schedule-input" type="time" required /></label>
            <label>Ends<input v-model="slot.end" class="schedule-input" type="time" required /></label>
          </div>
          <p v-if="slot.end && slot.end <= slot.start" class="mt-2 text-sm text-rose-800">Choose an end time after the start.</p>
          <button type="button" class="schedule-link" @click="form.slots.splice(index, 1)">Remove block</button>
        </fieldset>
        <div class="flex flex-wrap items-center gap-3">
          <button type="button" class="schedule-link" @click="addBlock"><ActionIcon name="calendar" class="mr-1" />Add block</button>
          <button class="schedule-action" :disabled="form.slots.some(slot => slot.end <= slot.start)">Save schedule</button>
        </div>
        <p v-for="(error, field) in form.errors" :key="field" role="alert" class="text-sm text-rose-800">{{ error }}</p>
      </fieldset>
    </form>
  </div></div>
</template>
