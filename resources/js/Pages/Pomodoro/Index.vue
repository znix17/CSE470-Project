<template>
  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Pomodoro Timer</h2>
    </template>

    <div class="py-8 flex flex-col items-center gap-6">
      <div class="text-3xl font-mono">{{ minutes }}:{{ seconds }}</div>

      <div class="flex gap-3">
        <button @click="startPause" class="px-4 py-2 bg-green-300 rounded">
          {{ running ? 'Pause' : 'Start' }}
        </button>
        <button @click="reset" class="px-4 py-2 bg-red-300 rounded">Reset</button>
      </div>

      <p class="text-sm text-gray-600 mt-4">
        Completed Sessions: {{ completedSessions.length }}
      </p>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, computed } from 'vue';
import axios from 'axios';

const duration = 25; // default Pomodoro in minutes
const timeLeft = ref(duration * 60);
const running = ref(false);
let timer;

const minutes = computed(() => String(Math.floor(timeLeft.value / 60)).padStart(2, '0'));
const seconds = computed(() => String(timeLeft.value % 60).padStart(2, '0'));

const completedSessions = ref([]);

const startPause = () => {
  running.value = !running.value;
  if (running.value) runTimer();
  else clearInterval(timer);
};

const runTimer = () => {
  timer = setInterval(() => {
    if (timeLeft.value > 0) timeLeft.value--;
    else completePomodoro();
  }, 1000);
};

const reset = () => {
  clearInterval(timer);
  timeLeft.value = duration * 60;
  running.value = false;
};

const completePomodoro = async () => {
  clearInterval(timer);
  running.value = false;
  timeLeft.value = duration * 60;

  try {
    const res = await axios.post('/pomodoros', { duration });
    completedSessions.value.push(res.data);
    alert('Pomodoro completed!');
  } catch (e) {
    alert('Failed to save session.');
  }
};
</script>
