<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
const props = defineProps({ meetings: Array, disabled: Boolean });
const emit = defineEmits(['change']);

function toggle(meeting) {
  emit('change', props.meetings.map(item =>
    item.id === meeting.id ? { ...item, done: !item.done } : item
  ));
}
</script>

<template>
  <li v-for="meeting in meetings" :key="meeting.id">
    <button type="button" :aria-pressed="!!meeting.done" :disabled="disabled"
      :aria-label="(meeting.done ? 'Reopen meeting: ' : 'Complete meeting: ') + meeting.title"
      class="flex min-h-11 w-full items-center gap-3 py-2 text-left disabled:opacity-60" @click="toggle(meeting)">
      <span aria-hidden="true" class="shrink-0 px-1 text-xl"><ActionIcon name="check" :checked="!!meeting.done" /></span>
      <span class="min-w-0">
        <span class="block text-xs font-medium text-indigo-800 dark:text-indigo-400">Meeting · {{ meeting.start }} – {{ meeting.end }}</span>
        <span class="block break-words" :class="{ 'line-through opacity-70': meeting.done }">{{ meeting.title }}</span>
      </span>
    </button>
  </li>
</template>
