<script setup>
import axios from 'axios';
import { computed, onMounted, onUnmounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({ completedCount: { type: Number, required: true } });
const storageKey = 'lifesync:focus:' + usePage().props.auth.user.id;
const duration = 25;
const session = ref(null);
const now = ref(Date.now());
const count = ref(props.completedCount);
const saving = ref(false);
const error = ref('');
let interval;

function restore() {
  const raw = localStorage.getItem(storageKey);
  session.value = raw ? JSON.parse(raw) : null;
  now.value = Date.now();
}
function persist(value) {
  if (value) localStorage.setItem(storageKey, JSON.stringify(value));
  else localStorage.removeItem(storageKey);
  session.value = value;
}
const seconds = computed(() => {
  if (!session.value) return duration * 60;
  if (!session.value.endsAt) return session.value.remaining;
  return Math.max(0, Math.ceil((session.value.endsAt - now.value) / 1000));
});
const clock = computed(() => [Math.floor(seconds.value / 60), seconds.value % 60]
  .map(n => String(n).padStart(2, '0')).join(':'));

function start(task = '') {
  restore();
  if (session.value) return;
  error.value = '';
  persist({ key: crypto.randomUUID(), task, endsAt: Date.now() + duration * 60000 });
}
function pauseOrResume() {
  now.value = Date.now();
  if (seconds.value === 0) return;
  persist(session.value.endsAt
    ? { ...session.value, endsAt: null, remaining: seconds.value }
    : { ...session.value, endsAt: now.value + seconds.value * 1000 });
}
async function finish() {
  if (!session.value || saving.value) return;
  const key = session.value.key;
  saving.value = true;
  error.value = '';
  try {
    await axios.post('/pomodoros', { duration, session_key: key });
    restore();
    if (session.value?.key === key) persist(null);
    count.value++;
  } catch {
    error.value = 'Your session finished. Retry saving it when connected.';
  } finally {
    saving.value = false;
  }
}
function tick() {
  now.value = Date.now();
  if (session.value?.endsAt && seconds.value === 0 && !saving.value && !error.value) finish();
}
function sync(event) {
  if (event.key === storageKey) { restore(); error.value = ''; }
}
onMounted(() => {
  restore();
  tick();
  interval = setInterval(tick, 1000);
  window.addEventListener('storage', sync);
});
onUnmounted(() => {
  clearInterval(interval);
  window.removeEventListener('storage', sync);
});
defineExpose({ start, active: computed(() => Boolean(session.value)) });
</script>

<template>
  <section id="focus" aria-labelledby="focus-title" class="rounded-3xl border border-violet-200 bg-gradient-to-br from-indigo-100 via-violet-100 to-pink-100 p-6 text-indigo-950 shadow-sm sm:p-8 dark:border-violet-800 dark:from-indigo-950 dark:via-slate-800 dark:to-purple-950 dark:text-white">
    <h2 id="focus-title" class="font-serif text-2xl">Focus session</h2>
    <p class="mt-2 break-words text-sm text-indigo-900 dark:text-indigo-200">{{ session?.task || '25 minutes of focused time' }}</p>
    <div role="timer" aria-label="Time remaining" class="my-5 font-mono text-5xl tracking-tight tabular-nums">{{ clock }}</div>
    <div class="flex flex-wrap gap-3">
      <button v-if="!session" class="focus-action" @click="start()">Start focus</button>
      <template v-else-if="seconds > 0">
        <button class="focus-action" @click="pauseOrResume">{{ session.endsAt ? 'Pause' : 'Resume' }}</button>
        <button class="rounded-lg px-3 underline" @click="persist(null)">Reset</button>
      </template>
      <button v-else class="focus-action" :disabled="saving" @click="finish">{{ saving ? 'Saving…' : 'Retry save' }}</button>
    </div>
    <p role="status" class="mt-4 text-sm text-indigo-900 dark:text-indigo-200">{{ error || count + ' completed sessions' }}</p>
  </section>
</template>

<style scoped>
.focus-action { @apply rounded-xl bg-white/90 px-4 py-3 font-semibold text-violet-950 shadow-sm hover:bg-white focus-visible:outline-violet-600; }
</style>
