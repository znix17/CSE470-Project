<script setup>
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';
import { Head, Link, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import ScheduleActivityDialog from '@/Components/ScheduleActivityDialog.vue';
import { activityStatus, activityTone, compareSlots, displayTime, weekdays } from '@/scheduleTimes';

defineOptions({ layout: AuthenticatedLayout });
const props = defineProps({ schedule: Object });
const editor = ref(null);
const now = ref(new Date());
const today = computed(() => weekdays[now.value.getDay()]);
const selected = ref(today.value);
const wholeWeek = ref(false);
let timer;

onMounted(() => {
  timer = setInterval(() => { now.value = new Date(); }, 15000);
});
onUnmounted(() => clearInterval(timer));
watch(today, (day, previous) => {
  if (selected.value === previous) selected.value = day;
});

const days = computed(() => {
  const ordered = [today.value, ...weekdays.filter(day => day !== today.value)];
  return ordered.map(day => ({
    day,
    slots: props.schedule.slots.filter(slot => slot.day === day).sort(compareSlots),
  }));
});
const status = computed(() => activityStatus(days.value[0].slots, now.value.toTimeString().slice(0, 5)));

function removeSchedule() {
  if (window.confirm('Delete this schedule and its weekly blocks?')) {
    router.delete(route('schedule.destroy', props.schedule.id));
  }
}
</script>

<template>
  <Head :title="schedule.title" />
  <div class="page-shell">
    <Link href="/schedule" class="schedule-link dark:text-violet-200">← All schedules</Link>
    <header class="page-heading">
      <h1 class="page-title">{{ schedule.title }}</h1>
      <div class="flex items-center gap-4">
        <Link :href="route('schedule.edit', schedule.id)" class="schedule-action">Edit schedule</Link>
        <button class="schedule-link dark:text-violet-200" @click="removeSchedule">Delete</button>
      </div>
    </header>

    <nav class="mb-4 md:hidden" aria-label="Schedule days">
      <div class="mb-2 flex items-center justify-between gap-2">
        <button class="min-h-11 rounded-xl px-2 font-medium" @click="selected = today; wholeWeek = false">Today</button>
        <button class="schedule-action" :aria-pressed="wholeWeek" @click="wholeWeek = !wholeWeek">
          {{ wholeWeek ? 'Single day' : 'Whole week' }}
        </button>
      </div>
      <div v-if="!wholeWeek" class="grid grid-cols-7 gap-1">
        <button v-for="day in weekdays" :key="day" :aria-label="day" :aria-pressed="selected === day"
          class="min-h-11 rounded-xl text-xs font-semibold"
          :class="selected === day ? 'bg-violet-700 text-white' : 'bg-white text-violet-900 dark:bg-slate-800 dark:text-violet-100'"
          @click="selected = day">{{ day.slice(0, 3) }}</button>
      </div>
    </nav>

    <div class="grid items-start gap-4 md:grid-cols-2 xl:grid-cols-3">
      <section v-for="group in days" :key="group.day" :aria-label="group.day"
        class="min-w-0 rounded-3xl border bg-white p-3 shadow-sm dark:bg-slate-800 sm:p-4"
        :class="[!wholeWeek && selected !== group.day && 'hidden md:block',
          group.day === today ? 'border-violet-400 ring-2 ring-violet-200 dark:ring-violet-900' : 'border-violet-100 dark:border-slate-700']">
        <header class="mb-2 flex items-center gap-2">
          <h2 class="font-serif text-2xl">{{ group.day }}</h2>
          <span v-if="group.day === today" class="rounded-full bg-violet-100 px-2 py-1 text-xs font-semibold text-violet-900">Today</span>
          <button class="ml-auto grid size-11 shrink-0 place-items-center rounded-full bg-violet-100 text-2xl text-violet-900 hover:bg-violet-200"
            :aria-label="'Add activity on ' + group.day" @click="editor.open(group.day)">+</button>
        </header>
        <ul v-if="group.slots.length" class="space-y-2">
          <li v-for="slot in group.slots" :key="slot.id">
            <button class="activity group" :class="activityTone(slot.label)"
              :aria-label="'Edit ' + slot.label + ', ' + displayTime(slot.start_time) + ' to ' + displayTime(slot.end_time)"
              @click="editor.open(group.day, slot)">
              <span class="border-r border-current/15 pr-2 text-xs leading-5 tabular-nums">
                <span class="block">{{ displayTime(slot.start_time) }}</span>
                <span class="block">{{ displayTime(slot.end_time) }}</span>
              </span>
              <span class="min-w-0 text-sm font-semibold [overflow-wrap:anywhere]">
                {{ slot.label }}
                <span v-if="group.day === today && status.has(slot.id)" class="ml-1 inline-block rounded-full bg-white/80 px-2 py-0.5 text-xs text-violet-900">
                  {{ status.get(slot.id) }}
                </span>
              </span>
              <svg aria-hidden="true" class="size-4 opacity-60 group-hover:opacity-100" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round">
                <path d="M4 16 16 4a2.8 2.8 0 0 1 4 4L8 20l-5 1zM14 6l4 4" />
              </svg>
            </button>
          </li>
        </ul>
        <button v-else class="min-h-14 w-full rounded-2xl border border-dashed border-violet-200 text-sm text-violet-800 dark:text-violet-200"
          @click="editor.open(group.day)">Add an activity</button>
      </section>
    </div>
    <ScheduleActivityDialog ref="editor" :schedule-id="schedule.id" @saved="selected = $event" />
  </div>
</template>

<style scoped>
.activity {
  @apply grid w-full grid-cols-[4.75rem_minmax(0,1fr)_1rem] items-center gap-2 rounded-2xl px-3 py-2 text-left text-slate-900 transition hover:ring-2 hover:ring-violet-300 dark:text-slate-50;
}
.sky { @apply bg-sky-100 dark:bg-sky-900; }
.peach { @apply bg-orange-100 dark:bg-orange-950; }
.rose { @apply bg-rose-100 dark:bg-rose-950; }
.mint { @apply bg-emerald-100 dark:bg-emerald-950; }
.lilac { @apply bg-violet-100 dark:bg-violet-950; }
</style>
