<script setup>
import { computed, nextTick, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PlannerDay from './PlannerDay.vue';
import WeeklyGoals from './WeeklyGoals.vue';

const props = defineProps({ plans: Object, currentMonth: Number, currentYear: Number, weeklyGoals: Array });
const today = new Date();
const isCurrentMonth = () => props.currentMonth === today.getMonth() && props.currentYear === today.getFullYear();
const selected = ref(isCurrentMonth() ? today.getDate() : 1);
const busy = ref(false);
const panel = ref(null);
const monthDate = computed(() => new Date(props.currentYear,props.currentMonth,1));
const monthLabel = computed(() => monthDate.value.toLocaleDateString(undefined,{month:'long',year:'numeric'}));
const days = computed(() => new Date(props.currentYear,props.currentMonth + 1,0).getDate());
function key(day) {
  return [props.currentYear,String(props.currentMonth+1).padStart(2,'0'),String(day).padStart(2,'0')].join('-');
}
function changeMonth(offset) {
  const target = new Date(props.currentYear,props.currentMonth+offset,1);
  visit(target);
}
function visit(target) {
  router.get(route('plan.create'), { year:target.getFullYear(), month:target.getMonth() }, { preserveScroll:true });
}
function goToday() {
  if (isCurrentMonth()) select(today.getDate());
  else visit(today);
}
async function select(day) {
  selected.value = day;
  await nextTick();
  if (window.matchMedia('(max-width: 1023px)').matches) {
    panel.value.querySelector('h2').focus({preventScroll:true});
    panel.value.scrollIntoView({block:'start'});
  }
}
const cells = computed(() => Array.from({length:days.value}, (_,i) => {
  const day = i+1;
  const plan = props.plans[key(day)];
  const tasks = plan?.tasks ?? [];
  const meetings = plan?.meetings ?? [];
  return { day, tasks:tasks.length, done:tasks.filter(task => task.done).length, meetings:meetings.length,
    preview:meetings[0]?.title || tasks.find(task => !task.done)?.text || plan?.notes || tasks[0]?.text,
    notes:!!plan?.notes };
}));
</script>

<template>
  <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,1.65fr)_minmax(20rem,1fr)]">
    <div class="min-w-0">
      <section aria-label="Monthly calendar" class="rounded-3xl border border-violet-200 bg-white/90 p-2 text-slate-900 shadow-sm sm:p-5">
        <header class="mb-3 flex flex-wrap items-center justify-between gap-2 px-1">
          <h2 aria-live="polite" class="font-serif text-xl sm:text-2xl">{{ monthLabel }}</h2>
          <div class="flex items-center gap-1">
            <button aria-label="Previous month" :disabled="busy" class="month-button" @click="changeMonth(-1)">‹</button>
            <button :disabled="busy" class="month-button text-sm" @click="goToday">Today</button>
            <button aria-label="Next month" :disabled="busy" class="month-button" @click="changeMonth(1)">›</button>
          </div>
        </header>
        <div class="grid grid-cols-7 gap-1 sm:gap-1.5">
          <span v-for="d in ['Sun','Mon','Tue','Wed','Thu','Fri','Sat']" :key="d" class="py-2 text-center text-xs text-slate-600">{{ d }}</span>
          <span v-for="n in monthDate.getDay()" :key="'empty'+n" aria-hidden="true" />
          <button v-for="cell in cells" :key="cell.day" :disabled="busy"
            :aria-label="monthLabel + ', day ' + cell.day + ', ' + cell.tasks + ' tasks, ' + cell.meetings + ' meetings'"
            :aria-pressed="selected === cell.day" :aria-current="isCurrentMonth() && today.getDate() === cell.day ? 'date' : undefined"
            class="flex min-h-14 min-w-0 flex-col items-start gap-1 rounded-lg border border-violet-100 bg-purple-50/60 p-1 text-left hover:bg-purple-100 focus-visible:ring-2 focus-visible:ring-violet-600 sm:min-h-24 sm:p-2"
            :class="{'ring-2 ring-inset ring-violet-500': selected === cell.day}" @click="select(cell.day)">
            <span class="rounded px-1 text-sm font-medium" :class="{'bg-violet-700 text-white': isCurrentMonth() && today.getDate() === cell.day}">{{ cell.day }}</span>
            <span v-if="cell.preview" class="hidden w-full truncate text-xs text-slate-600 sm:block">{{ cell.preview }}</span>
            <span class="flex flex-wrap gap-1 px-1" aria-hidden="true">
              <i v-if="cell.tasks" class="dot" :class="cell.done === cell.tasks ? 'bg-emerald-500' : 'bg-violet-500'" />
              <i v-if="cell.meetings" class="dot bg-indigo-500" /><i v-if="cell.notes" class="dot bg-rose-400" />
            </span>
          </button>
        </div>
        <div class="mt-3 flex flex-wrap gap-x-4 px-1 text-xs text-slate-600">
          <span v-for="item in [['Tasks','bg-violet-500'],['All done','bg-emerald-500'],['Meetings','bg-indigo-500'],['Notes','bg-rose-400']]" :key="item[0]" class="inline-flex items-center gap-1"><i class="dot" :class="item[1]" />{{ item[0] }}</span>
        </div>
      </section>
      <WeeklyGoals :goals="weeklyGoals" />
    </div>
    <div ref="panel" class="min-w-0">
      <PlannerDay :key="key(selected)" :date="key(selected)" :plan="plans[key(selected)]" @busy="busy = $event" />
    </div>
  </div>

</template>

<style scoped>
.month-button { @apply min-h-11 min-w-9 rounded-xl bg-violet-50 px-2 font-semibold text-violet-900 hover:bg-violet-100; }
.dot { @apply inline-block h-1.5 w-1.5 rounded-full; }
</style>
