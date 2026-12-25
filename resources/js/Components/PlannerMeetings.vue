<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import { router } from '@inertiajs/vue3';
import { nextTick, reactive, ref } from 'vue';

const props = defineProps({ date: String, meetings: Array, busy: Boolean });
const emit = defineEmits(['save', 'busy']);
const defaults = () => ({ title: '', start: '09:00', end: '09:30', url: '' });
const draft = reactive(defaults());
const open = ref(false);
const original = ref(null);
const targetDate = ref(props.date);
const titleInput = ref(null);
const feedback = ref('');

async function openEditor(meeting = null) {
  original.value = meeting;
  targetDate.value = props.date;
  Object.assign(draft, defaults(), meeting && {
    title: meeting.title, start: meeting.start, end: meeting.end, url: meeting.url ?? '',
  });
  feedback.value = '';
  open.value = true;
  await nextTick();
  titleInput.value?.focus();
}

function submit() {
  if (!original.value) return add();
  emit('busy', true);
  feedback.value = '';
  router.patch(route('plan.meetings.update', original.value.id), {
    ...draft, date: targetDate.value, source_date: props.date, previous: original.value,
  }, {
    preserveScroll: true,
    onSuccess: () => {
      feedback.value = targetDate.value === props.date ? 'Meeting updated.' : 'Meeting moved to ' + targetDate.value + '.';
      open.value = false;
    },
    onError: errors => { feedback.value = Object.values(errors)[0]; },
    onFinish: () => emit('busy', false),
  });
}

function add() {
  if (!draft.title.trim()) return;
  const meeting = { ...draft, title: draft.title.trim(), id: crypto.randomUUID() };
  emit('save', [...props.meetings, meeting].sort((a,b) => a.start.localeCompare(b.start)), () => {
    Object.assign(draft, defaults());
    open.value = false;
  });
}
function remove(meeting) {
  if (window.confirm('Remove this meeting from your planner?')) {
    emit('save', props.meetings.filter(m => m.id !== meeting.id));
  }
}
function download(meeting) {
  const stamp = date => date.toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, '');
  const text = value => value.replace(/\\/g, '\\\\').replace(/\r\n|\r|\n/g, '\\n').replace(/[,;]/g, '\\$&');
  const lines = ['BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//LifeSync//Planner//EN', 'BEGIN:VEVENT',
    'UID:' + meeting.id + '@lifesync.local', 'DTSTAMP:' + stamp(new Date()),
    'DTSTART:' + stamp(new Date(props.date + 'T' + meeting.start)),
    'DTEND:' + stamp(new Date(props.date + 'T' + meeting.end)), 'SUMMARY:' + text(meeting.title)];
  if (meeting.url) lines.push('URL:' + meeting.url);
  lines.push('END:VEVENT', 'END:VCALENDAR', '');
  const url = URL.createObjectURL(new Blob([lines.join('\r\n')], { type: 'text/calendar;charset=utf-8' }));
  const link = document.createElement('a');
  link.href = url;
  link.download = 'lifesync-' + props.date + '.ics';
  link.click();
  setTimeout(() => URL.revokeObjectURL(url), 1000);
}
</script>

<template>
  <section class="mt-6 border-t border-violet-100 pt-4">
    <div class="flex items-center justify-between gap-2">
      <h3 class="font-semibold">Meetings</h3>
      <button type="button" class="planner-link" :aria-expanded="open" @click="open ? open = false : openEditor()"><ActionIcon v-if="!open" name="calendar" class="mr-1" />{{ open ? 'Close' : 'Add meeting' }}</button>
    </div>
    <form v-if="open" class="my-3 space-y-3 rounded-xl bg-indigo-50 p-3" @submit.prevent="submit">
      <label class="block text-sm">Meeting title<input ref="titleInput" v-model.trim="draft.title" required maxlength="200" class="planner-input" /></label>
      <label v-if="original" class="block text-sm">Meeting date<input v-model="targetDate" required type="date" class="planner-input" /></label>
      <div class="grid gap-3 min-[420px]:grid-cols-2">
        <label class="min-w-0 text-sm">Starts<input v-model="draft.start" type="time" required class="planner-input" /></label>
        <label class="min-w-0 text-sm">Ends<input v-model="draft.end" type="time" required class="planner-input" /></label>
      </div>
      <label class="block text-sm">Meeting or booking link (optional)<input v-model.trim="draft.url" type="url" pattern="https://.+" placeholder="https://calendly.com/…" class="planner-input" /></label>
      <p v-if="draft.end <= draft.start" class="text-sm">Choose an end time after the start.</p>
      <button class="planner-action" :disabled="busy || draft.end <= draft.start">{{ original ? 'Save changes' : 'Save meeting' }}</button>
      <button type="button" class="planner-link ml-3" @click="open = false">Cancel</button>
    </form>
    <p v-if="!meetings.length && !open" class="text-sm text-slate-600">No meetings scheduled.</p>
    <p role="status" class="text-sm text-violet-900">{{ feedback }}</p>
    <article v-for="meeting in meetings" :key="meeting.id" class="mt-2 rounded-xl bg-indigo-50 p-3">
      <p class="text-xs font-semibold text-indigo-800">{{ meeting.start }} – {{ meeting.end }}</p>
      <p class="break-words font-medium">{{ meeting.title }}</p>
      <div class="flex flex-wrap gap-x-4 text-sm">
        <button type="button" class="planner-link" @click="openEditor(meeting)">Edit or reschedule</button>
        <a v-if="meeting.url" :href="meeting.url" target="_blank" rel="noopener noreferrer" class="planner-link">Open link ↗</a>
        <button class="planner-link" @click="download(meeting)">Download .ics</button>
        <button class="planner-link" :disabled="busy" @click="remove(meeting)">Remove</button>
      </div>
    </article>
  </section>
</template>
