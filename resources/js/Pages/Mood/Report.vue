<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import { computed, ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { moods } from '@/moods';

defineOptions({ layout: AuthenticatedLayout });
const props = defineProps({ history: Array, summary: Object });
const byMood = Object.fromEntries(moods.map(mood => [mood.key, mood]));
const byDate = computed(() => Object.fromEntries(props.history.map(entry => [entry.date, entry])));
const logged = computed(() => props.history.filter(entry => entry.mood));
const months = computed(() => [...new Set(props.history.map(entry => entry.date.slice(0, 7)))]);
const selectedDate = ref(logged.value.at(-1)?.date ?? props.history.at(-1)?.date);
const selectedMonth = ref(selectedDate.value?.slice(0, 7));
const detail = computed(() => byDate.value[selectedDate.value]);
const asDate = key => new Date(key + 'T12:00:00');
const shortDate = key => asDate(key).toLocaleDateString(undefined, { month: 'short', day: 'numeric' });
const monthName = key => asDate(key + '-01').toLocaleDateString(undefined, { month: 'long', year: 'numeric' });
const offset = computed(() => asDate(selectedMonth.value + '-01').getDay());
const days = computed(() => {
  const date = asDate(selectedMonth.value + '-01');
  const count = new Date(date.getFullYear(), date.getMonth() + 1, 0).getDate();
  return Array.from({ length: count }, (_, i) => {
    const key = selectedMonth.value + '-' + String(i + 1).padStart(2, '0');
    return { day: i + 1, key, inReport: !!byDate.value[key], mood: byMood[byDate.value[key]?.mood] };
  });
});
function chooseMonth(month) {
  selectedMonth.value = month;
  const entries = props.history.filter(entry => entry.date.startsWith(month));
  selectedDate.value = (entries.filter(entry => entry.mood).at(-1) ?? entries.at(-1))?.date;
}

const metrics = computed(() => {
  const moodText = key => byMood[key] ? byMood[key].icon + ' ' + byMood[key].label : '—';
  return [
    ['Most common mood', moodText(props.summary.most_common)],
    ['Latest mood', moodText(props.summary.last_mood)],
    ['Same-mood streak', props.summary.streak + (props.summary.streak === 1 ? ' day' : ' days')],
    ['Average mood score', props.summary.avg_score == null ? '—' : props.summary.avg_score + ' / 5'],
  ];
});
</script>

<template>
  <Head title="Mood insights" />
  <div class="page-shell">
    <header class="page-heading">
      <div><h1 class="page-title">Mood insights</h1>
        <p v-if="history.length" class="mt-1 text-sm opacity-75">{{ shortDate(history[0].date) }} – {{ shortDate(history.at(-1).date) }} · {{ logged.length }} of {{ history.length }} days logged</p>
      </div>
      <Link href="/dashboard" class="schedule-action"><ActionIcon name="list" class="mr-1" />Today’s check-in</Link>
    </header>
    <dl class="mb-4 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
      <div v-for="[label, value] in metrics" :key="label" class="surface-card flex flex-col justify-between gap-3">
        <dt class="text-sm text-slate-600">{{ label }}</dt><dd class="font-serif text-xl sm:text-2xl">{{ value }}</dd>
      </div>
    </dl>
    <div class="grid gap-4 lg:grid-cols-2">
      <section v-if="selectedMonth" class="surface-card">
        <header class="mb-4 flex flex-wrap items-center justify-between gap-2">
          <h2 class="font-serif text-2xl">Mood calendar</h2>
          <select :value="selectedMonth" aria-label="Calendar month" class="min-h-11 rounded-xl border-violet-200 text-sm" @change="chooseMonth($event.target.value)">
            <option v-for="month in months" :key="month" :value="month">{{ monthName(month) }}</option>
          </select>
        </header>
        <div class="grid grid-cols-7 gap-1 text-center">
          <span v-for="day in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']" :key="day" class="py-1 text-xs text-slate-600">{{ day }}</span>
          <span v-for="n in offset" :key="'blank' + n" />
          <button v-for="cell in days" :key="cell.key" :disabled="!cell.inReport"
            :aria-pressed="cell.key === selectedDate" :aria-label="shortDate(cell.key) + ', ' + (cell.mood?.label ?? 'No check-in')"
            class="flex min-h-12 min-w-0 flex-col items-center rounded-lg border border-violet-100 py-1 text-xs disabled:opacity-40 sm:min-h-16"
            :class="[cell.mood?.color ?? 'bg-violet-50/60', cell.key === selectedDate && 'ring-2 ring-inset ring-violet-500']"
            @click="selectedDate = cell.key">{{ cell.day }}<span aria-hidden="true" class="text-base">{{ cell.mood?.icon }}</span></button>
        </div>
        <div v-if="detail" aria-live="polite" class="mt-4 rounded-xl bg-violet-50 p-3 text-sm">
          <strong>{{ shortDate(detail.date) }}</strong> · {{ byMood[detail.mood]?.label ?? 'No check-in' }}
          <p v-if="detail.note" class="mt-1 whitespace-pre-line break-words">{{ detail.note }}</p>
        </div>
      </section>
      <section class="surface-card">
        <h2 class="font-serif text-2xl">Mood trend</h2>
        <p v-if="!logged.length" class="mt-4 text-sm text-slate-600">Your trend starts with your first check-in.</p>
        <template v-else>
          <p class="mt-1 text-sm text-slate-600">Daily scores from 1 to 5. Gaps are days without a check-in.</p>
          <div class="mt-6 flex h-32 items-end gap-px border-b border-violet-200 sm:gap-1" aria-hidden="true">
            <div v-for="entry in history" :key="entry.date" class="min-w-0 flex-1 rounded-t bg-violet-400"
              :style="{ height: (entry.score ?? 0) * 20 + '%' }" :title="shortDate(entry.date) + ' · ' + (entry.score ?? 'No check-in')" />
          </div>
          <div class="mt-1 flex justify-between text-xs text-slate-600"><span>{{ shortDate(history[0].date) }}</span><span>{{ shortDate(history.at(-1).date) }}</span></div>
          <details class="mt-5 rounded-xl border border-violet-100 px-3">
            <summary class="cursor-pointer py-3 text-sm font-medium">View logged scores ({{ logged.length }})</summary>
            <ul class="divide-y divide-violet-100 text-sm"><li v-for="entry in logged" :key="entry.date" class="flex flex-wrap justify-between gap-2 py-2">
              <span>{{ shortDate(entry.date) }}</span><span>{{ byMood[entry.mood]?.label }} · {{ entry.score }} / 5</span>
            </li></ul>
          </details>
        </template>
      </section>
    </div>
  </div>
</template>
