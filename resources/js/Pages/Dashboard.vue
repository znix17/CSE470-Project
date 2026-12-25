<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import { Head, Link, router, useForm } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import FocusTimer from '@/Components/FocusTimer.vue';
import AnalogClock from '@/Components/AnalogClock.vue';
import DailyQuote from '@/Components/DailyQuote.vue';
import HeaderWeather from '@/Components/HeaderWeather.vue';
import DailyCheckIn from '@/Components/DailyCheckIn.vue';

import MeetingTaskRows from '@/Components/MeetingTaskRows.vue';
import { compareSlots, displayTime } from '@/scheduleTimes';

const props = defineProps({ date: String, todayMood: String, tasks: Array, meetings: Array, schedules: Array, completedCount: Number });
const taskForm = useForm({ date: props.date, text: '' });
const timer = ref(null);
const changing = ref(false);
const notice = ref('');
const localDate = new Date();
const today = [localDate.getFullYear(), String(localDate.getMonth()+1).padStart(2,'0'), String(localDate.getDate()).padStart(2,'0')].join('-');
onMounted(() => {
  if (today !== props.date) router.get('/dashboard', { date: today }, { replace: true });
});
const dateLabel = computed(() => new Date(props.date + 'T12:00:00')
  .toLocaleDateString(undefined, { weekday: 'long', month: 'long', day: 'numeric' }));
const agenda = computed(() => props.schedules.flatMap(schedule =>
  schedule.slots.map(slot => ({ ...slot, schedule: schedule.title, href: '/schedule/' + schedule.id }))
).sort(compareSlots));
function add() {
  if (!taskForm.text.trim() || taskForm.processing) return;
  taskForm.date = props.date;
  taskForm.post('/today/tasks', { preserveScroll: true, onSuccess: () => taskForm.reset('text') });
}
function toggle(task, index) {
  changing.value = true;
  notice.value = '';
  router.patch('/today/tasks/' + index, { date: props.date, text: task.text, done: !task.done }, {
    preserveScroll: true, onError: errors => { notice.value = Object.values(errors)[0]; },
    onFinish: () => { changing.value = false; },
  });
}
const meetingPreview = computed(() => props.meetings
  .filter(meeting => !meeting.done)
  .sort((a, b) => a.start.localeCompare(b.start)));

function saveMeetings(meetings) {
  changing.value = true;
  notice.value = '';
  router.post(route('plan.store'), { date: props.date, meetings, previous: { meetings: props.meetings } }, {
    preserveScroll: true,
    onError: errors => { notice.value = Object.values(errors)[0]; },
    onFinish: () => { changing.value = false; },
  });
}
function focus(task) {
  timer.value.start(task.text);
  document.getElementById('focus')?.scrollIntoView({ block: 'center' });
}
</script>

<template>
  <Head title="Today" />
  <AuthenticatedLayout>
    <div class="page-shell dark:text-stone-100">
      <header class="mb-7 grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-5 border-b border-violet-200/80 pb-6 lg:grid-cols-[auto_minmax(0,1fr)_auto_auto] lg:gap-x-8">
        <div class="min-w-0">
          <p class="mb-2 text-sm font-medium text-violet-800 dark:text-violet-200">{{ dateLabel }}</p>
          <h1 class="font-serif text-5xl tracking-tight sm:text-6xl">Today</h1>
        </div>
        <HeaderWeather v-if="date === today" class="col-start-2 row-start-1 justify-self-end lg:col-start-3" />
        <DailyQuote :date="props.date" class="lg:col-start-2 lg:row-start-1" />
        <AnalogClock class="justify-self-center lg:col-start-4 lg:row-start-1" />
      </header>
      <aside v-if="meetingPreview.length" aria-label="Today's meetings" class="mb-5 rounded-2xl border border-violet-200 bg-violet-50 px-5 py-3 text-violet-950">
        <h2 class="text-sm font-semibold">Today’s meetings <span class="font-normal">({{ meetingPreview.length }} remaining)</span></h2>
        <ul class="mt-1 grid gap-x-6 gap-y-1 sm:grid-cols-2">
          <li v-for="meeting in meetingPreview.slice(0, 2)" :key="meeting.id" class="min-w-0 break-words text-sm">
            <time class="font-semibold">{{ meeting.start }}</time> · {{ meeting.title }}
            <a v-if="meeting.url" :href="meeting.url" target="_blank" rel="noopener noreferrer"
              :aria-label="'Open meeting link for ' + meeting.title + ' (new tab)'"
              class="inline-flex min-h-11 items-center px-2 font-medium text-violet-800 underline underline-offset-4">Open link ↗</a>
          </li>
        </ul>
      </aside>
      <div class="grid gap-4 lg:grid-cols-2">
        <section class="min-w-0 rounded-3xl border border-rose-100 bg-gradient-to-br from-rose-50 to-white p-5 shadow-sm dark:from-gray-800 dark:to-gray-800 sm:p-8 dark:border-gray-700 dark:bg-gray-800">
          <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="font-serif text-3xl">Your tasks</h2>
            <Link href="/plan/create" class="text-sm font-medium text-violet-800 underline decoration-violet-300 underline-offset-4 dark:text-violet-200"><ActionIcon name="calendar" class="mr-1" />Open calendar</Link>
          </div>
          <form class="my-5 flex flex-wrap gap-2" @submit.prevent="add">
            <label class="sr-only" for="task-text">New task</label>
            <input id="task-text" v-model="taskForm.text" required maxlength="1000" placeholder="What needs doing?"
              class="min-w-0 flex-1 rounded-xl border-violet-200 focus:border-violet-500 focus:ring-violet-500 text-stone-900" />
            <button class="rounded-xl bg-violet-200 px-4 py-3 font-semibold text-violet-950 hover:bg-violet-300" :disabled="taskForm.processing || changing"><ActionIcon name="list" class="mr-1" />Add task</button>
          </form>
          <p v-if="taskForm.errors.text || notice" role="alert">{{ taskForm.errors.text || notice }}</p>
          <ul v-if="tasks.length || meetings.length" class="divide-y">
            <li v-for="(task, index) in tasks" :key="index" class="flex items-center gap-3 py-3">
              <button :aria-label="(task.done ? 'Reopen ' : 'Complete ') + task.text" :aria-pressed="!!task.done"
                :disabled="changing || taskForm.processing" class="shrink-0 rounded-lg p-2 text-xl" @click="toggle(task,index)"><ActionIcon name="check" :checked="!!task.done" /></button>
              <span class="min-w-0 flex-1 break-words" :class="{ 'line-through opacity-70': task.done }">{{ task.text }}</span>
              <button v-if="!task.done" :disabled="timer?.active" class="rounded-full border border-violet-200 bg-violet-50 px-3 py-2 text-sm text-violet-900 disabled:opacity-50" @click="focus(task)">Focus</button>
            </li>
            <MeetingTaskRows :meetings="meetings" :disabled="changing || taskForm.processing" @change="saveMeetings" />
          </ul>
          <p v-else class="text-sm">Your task list is empty for today.</p>
        </section>
        <FocusTimer ref="timer" :completed-count="completedCount" />
        <section class="rounded-3xl border border-indigo-100 bg-gradient-to-br from-indigo-50 to-white p-6 shadow-sm dark:from-gray-800 dark:to-gray-800 dark:border-gray-700 dark:bg-gray-800">
          <div class="flex flex-wrap items-baseline justify-between gap-2">
            <h2 class="font-serif text-2xl">On your schedule</h2><Link href="/schedule" class="text-sm font-medium text-violet-800 underline decoration-violet-300 underline-offset-4 dark:text-violet-200">View schedules</Link>
          </div>
          <ul class="mt-4 divide-y" v-if="agenda.length"><li v-for="slot in agenda" :key="slot.id" class="py-3">
            <p class="text-sm">{{ displayTime(slot.start_time) }} – {{ displayTime(slot.end_time) }}</p>
            <Link :href="slot.href" class="break-words font-semibold">{{ slot.label }}</Link>
            <span class="ml-2 text-sm">{{ slot.schedule }}</span>
          </li></ul>
          <p v-else class="mt-3 text-sm">No scheduled blocks today.</p>
        </section>
        <DailyCheckIn :mood="todayMood" />
      </div>
    </div>
  </AuthenticatedLayout>
</template>
