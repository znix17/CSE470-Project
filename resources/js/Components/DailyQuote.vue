<script setup>
import { computed } from 'vue';

const props = defineProps({ date: { type: String, required: true } });
const quotes = [
  'Small steps still move you forward.',
  'Leave a little room in your plans for something lovely.',
  'A quiet beginning is still a beginning.',
  'Give one thing your full attention.',
  'Write down the thought you want to remember.',
  'Breathe. You’re doing great.',
  'Start with what fits in the time you have.',
  'There is room to change your mind.',
  'Some days, showing up is the whole practice.',
  'Let the first draft be a place to think.',
  'Your next step can be smaller than your last one.',
  'Rest belongs on the calendar, too.',
  'Keep a little curiosity for the familiar.',
  'Choose one thing you’ll be glad you started.',
  'Every day is a new chance to grow.',
  'You can pick up where you left off.',
  'Notice what made today easier.',
  'A pause can give a good idea room to arrive.',
  'Make a little time for the work you enjoy.',
  'An empty page is an invitation.',
  'Look back long enough to see how far you’ve come.',
  'You’re capable of amazing things.',
  'A good question is a fine place to start.',
  'Let one small promise to yourself count.',
  'A change of pace can be part of the plan.',
  'Finish the sentence before you edit it.',
  'Give yourself time to learn the shape of a new habit.',
  'Take the walk. The list will still be here.',
  'Some progress only shows up when you look back.',
  'Make a note of the moment before it slips away.',
  'Tomorrow’s plan can start with one line today.',
];

// A calendar-day index keeps the quote stable across refreshes and daylight-saving changes.
const quote = computed(() => quotes[Math.floor(Date.parse(props.date + 'T00:00:00Z') / 86400000) % quotes.length]);
</script>

<template>
  <figure class="min-w-0 border-l-2 border-rose-300 pl-4 dark:border-rose-400">
    <figcaption class="mb-1 text-xs font-semibold text-violet-800 dark:text-violet-200">Daily quote</figcaption>
    <blockquote class="max-w-md text-pretty font-serif text-lg italic leading-snug text-slate-800 dark:text-violet-50 sm:text-xl">“{{ quote }}”</blockquote>
  </figure>
</template>
