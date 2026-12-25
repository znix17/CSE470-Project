<script setup>
import axios from 'axios';
import { ref, watch } from 'vue';
import { moods } from '@/moods';

const props = defineProps({ mood: String });
const selected = ref(props.mood);
const message = ref('');
const busy = ref(false);
watch(() => props.mood, mood => { selected.value = mood; });

async function save(mood) {
  busy.value = true;
  try {
    const { data } = await axios.post('/mood', { mood });
    selected.value = data.mood;
    message.value = 'Check-in saved.';
  } catch { message.value = 'Could not save your check-in. Try again.'; }
  finally { busy.value = false; }
}
</script>
<template>
  <section class="rounded-3xl border border-pink-100 bg-white/90 p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
    <h2 class="font-serif text-2xl">How are you feeling?</h2>
    <div role="group" aria-label="Mood check-in" class="mt-4 grid grid-cols-3 gap-2 sm:grid-cols-4">
      <button v-for="mood in moods" :key="mood.key" type="button" :disabled="busy"
        :aria-pressed="selected === mood.key" :class="mood.color"
        class="relative flex min-h-16 flex-col items-center justify-center gap-1 rounded-2xl py-2 text-xs font-medium text-slate-900
               motion-safe:transition-transform motion-safe:hover:-translate-y-0.5 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600
               aria-pressed:ring-2 aria-pressed:ring-inset aria-pressed:ring-violet-700"
        @click="save(mood.key)">
        <span aria-hidden="true" class="text-2xl leading-none">{{ mood.icon }}</span>
        {{ mood.label }}
        <span v-if="selected === mood.key" aria-hidden="true" class="absolute right-2 top-1 text-violet-800">✓</span>
      </button>
    </div>
    <p v-if="message" role="status" class="mt-3 text-sm">{{ message }}</p>
  </section>
</template>
