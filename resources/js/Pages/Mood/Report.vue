<script setup>
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref, onMounted } from 'vue';

import { Chart } from 'chart.js/auto';

const sparkRef= ref(null);
onMounted(() => {
  if (!props.history?.length) return;

  const ctx = sparkRef.value.getContext('2d');

  const moodValueMap = {
    sad: 1,
    angry: 2,
    anxious: 3,
    indifferent: 3,
    normal: 5,            
    relaxed: 5,
    happy: 6,
  };

  const labels = props.history.map(h => h.date);
  const values = props.history.map(h => moodValueMap[h.mood] ?? 3);

  new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [
        {
          data: values,
          borderWidth: 2,
          tension: 0.4,
          borderColor: 'rgba(99,102,241,0.9)',
          backgroundColor: 'rgba(99,102,241,0.15)',
          pointRadius: 2,
          pointHoverRadius: 4
        }
      ]
    },
    options: {
      plugins: { legend: { display: false } },
      scales: { x: { display: false }, y: { display: false } },
      maintainAspectRatio: false
    }
  });
});
const props = defineProps({
  history: Array,
  summary: Object,
});

const moodLabels = {
  sad: 'Sad',
  angry: 'Angry',
  anxious: 'Anxious',
  normal: 'Normal',
  indifferent: 'Indifferent',
  happy: 'Happy',
  relaxed: 'Relaxed',
};

const emojiMap = {
  sad: '😢',
  angry: '😠',
  anxious: '😟',
  normal: '😐',
  indifferent: '🤷',
  happy: '😊',
  relaxed: '😌',
};

const moodColors = {
  sad: "bg-blue-200",
  angry: "bg-red-400",
  anxious: "bg-purple-400",
  normal: "bg-gray-200",
  indifferent: "bg-gray-300",
  happy: "bg-green-200",
  relaxed: "bg-yellow-200",
};

const today = new Date();
const currentMonth = today.getMonth();
const currentYear = today.getFullYear();

const monthNames = [
  'January', 'February', 'March', 'April', 'May', 'June',
  'July', 'August', 'September', 'October', 'November', 'December'
];

const daysInMonth = computed(() => new Date(currentYear, currentMonth + 1, 0).getDate());
const offset = computed(() => new Date(currentYear, currentMonth, 1).getDay());

function toYMD(d) {
  const dt = new Date(d);
  const y = dt.getFullYear();
  const m = String(dt.getMonth() + 1).padStart(2, '0');
  const day = String(dt.getDate()).padStart(2, '0');
  return `${y}-${m}-${day}`;
}

const moodByDate = computed(() => {
  const map = {};
  (props.history || []).forEach(h => {
    if (!h?.date) return;
    try {
      const key = toYMD(h.date);
      map[key] = {
        mood: h.mood,
        emoji: h.emoji ?? (h.mood ? (emojiMap[h.mood] ?? '🙂') : null),
        note: h.note ?? null,
      };
    } catch (e) {}
  });
  return map;
});

function formatDateKey(day) {
  return `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
}

function isToday(day) {
  return today.getFullYear() === currentYear &&
         today.getMonth() === currentMonth &&
         today.getDate() === day;
}

const weekdayLabels = ['Sun','Mon','Tue','Wed','Thu','Fri','Sat'];
</script>

<template>
  <Head title="Mood Report" />

  <div class="min-h-screen px-6 py-8">
    <div class="mx-auto max-w-5xl">

      <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-semibold text-gray-800">Mood Report</h1>
        <Link href="/dashboard" class="text-sm text-indigo-600 hover:underline">Back to dashboard</Link>
      </div>

  
      <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 mb-6">
        <div class="p-4 rounded-2xl bg-white/70 backdrop-blur-md shadow-sm border border-gray-100">
          <div class="text-xs text-gray-500">Most common</div>
          <div class="mt-2 text-lg font-medium text-gray-800">{{ moodLabels[props.summary.most_common] ?? '—' }}</div>
          <div class="text-2xl mt-1">{{ emojiMap[props.summary.most_common] ?? '—' }}</div>
        </div>

        <div class="p-4 rounded-2xl bg-white/70 backdrop-blur-md shadow-sm border border-gray-100">
          <div class="text-xs text-gray-500">Current streak</div>
          <div class="mt-2 text-lg font-medium text-gray-800">{{ props.summary.streak ?? 0 }} days</div>
          <div class="text-sm text-gray-600 mt-1">{{ moodLabels[props.summary.streak_mood] ?? '—' }}</div>
        </div>

        <div class="p-4 rounded-2xl bg-white/70 backdrop-blur-md shadow-sm border border-gray-100">
          <div class="text-xs text-gray-500">Average score</div>
          <div class="mt-2 text-lg font-medium text-gray-800">{{ props.summary.avg_score ?? '—' }}</div>
          <div class="text-xs text-gray-600 mt-1">(1 low — 5 high)</div>
        </div>

        <div class="p-4 rounded-2xl bg-white/70 backdrop-blur-md shadow-sm border border-gray-100">
          <div class="text-xs text-gray-500">Latest</div>
          <div class="mt-2 text-lg font-medium text-gray-800">{{ moodLabels[props.summary.last_mood] ?? '—' }}</div>
          <div class="text-2xl mt-1">{{ emojiMap[props.summary.last_mood] ?? '—' }}</div>
        </div>
      </div>

      <div class="grid grid-cols-1 gap-4 mb-6">

        <div class="lg:col-span-1 p-4 rounded-2xl bg-gradient-to-br from-indigo-50 to-white shadow-sm border border-white/40">
          <div class="text-xs text-gray-500 mb-2">Mood Trend</div>
          <div class="w-full h-40">
            <canvas ref="sparkRef"></canvas>
          </div>
        </div>


        <!-- calendar -->
        <div class="p-4 rounded-2xl bg-white/70 backdrop-blur-md shadow-sm border border-gray-100">
          <div class="flex items-center justify-between mb-3">
            <div class="text-xs text-gray-500 font-semibold">Monthly mood calendar</div>
            <div class="text-xs text-gray-500">
              {{ monthNames[currentMonth] }} {{ currentYear }}
            </div>
          </div>

          <div class="grid grid-cols-7 gap-1 text-center text-xs mb-2">
            <div v-for="d in weekdayLabels" :key="d" class="font-semibold p-2 bg-gray-100 rounded">
              {{ d }}
            </div>
          </div>

          <div class="grid grid-cols-7 gap-1 text-center text-sm">

            <div v-for="n in offset" :key="'empty-'+n" class="p-2"></div>

            <div v-for="day in daysInMonth"
                 :key="day"
                 class="border rounded p-3 min-h-28 cursor-default transition"
                 :class="[
                   isToday(day) ? 'ring-2 ring-indigo-400' : '',
                   moodColors[moodByDate[formatDateKey(day)]?.mood] ?? ''
                 ]">

              <div class="text-sm font-medium text-gray-700">{{ day }}</div>

              <div class="mt-3 text-2xl">
                <span v-if="moodByDate[formatDateKey(day)]">
                  {{ moodByDate[formatDateKey(day)].emoji }}
                </span>
              </div>

            </div>
          </div>

          <div class="mt-3 text-xs text-gray-500">
            The empty boxes represent the days you forgot to track your mood 
          </div>
        </div>

      </div>

    </div>
  </div>
</template>

<style scoped>
.min-h-28 { min-height: 7rem; }
</style>
