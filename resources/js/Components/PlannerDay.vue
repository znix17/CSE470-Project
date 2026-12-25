<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import { computed, ref } from 'vue';
import { router } from '@inertiajs/vue3';
import PlannerMeetings from './PlannerMeetings.vue';

import MeetingTaskRows from '@/Components/MeetingTaskRows.vue';

const props = defineProps({ date: String, plan: Object });
const emit = defineEmits(['busy']);
const label = computed(() => new Date(props.date + 'T12:00:00').toLocaleDateString(undefined, { weekday:'long', month:'short', day:'numeric' }));
const tasks = computed(() => props.plan?.tasks ?? []);
const meetings = computed(() => props.plan?.meetings ?? []);
const notes = ref(props.plan?.notes ?? '');
const draft = ref('');
const edited = ref('');
const editing = ref(null);
const busy = ref(false);
const message = ref('');
const conflict = ref(false);

function save(field, value, success) {
  if (busy.value) return;
  busy.value = true;
  emit('busy', true);
  message.value = '';
  conflict.value = false;
  const previous = props.plan?.[field] ?? (field === 'notes' ? null : []);
  router.post(route('plan.store'), { date: props.date, [field]: value, previous: { [field]: previous } }, {
    preserveScroll: true,
    onSuccess: () => { success?.(); message.value = 'Saved.'; },
    onError: errors => { message.value = Object.values(errors)[0]; conflict.value = !!errors.conflict; },
    onFinish: () => { busy.value = false; emit('busy', false); },
  });
}
function add() {
  if (draft.value.trim()) save('tasks', [...tasks.value, { text:draft.value.trim(), done:false }], () => { draft.value = ''; });
}
function update(index, changes, success) {
  save('tasks', tasks.value.map((task,i) => i === index ? { ...task, ...changes } : task), success);
}
function edit(index) {
  edited.value = tasks.value[index].text;
  editing.value = index;
}
function remove(index) {
  if (window.confirm('Delete this task?')) save('tasks', tasks.value.filter((_,i) => i !== index));
}
</script>

<template>
  <section class="scroll-mt-4 rounded-3xl border border-violet-200 bg-white p-4 text-slate-900 shadow-sm sm:p-6" aria-labelledby="selected-date">
    <h2 id="selected-date" tabindex="-1" class="font-serif text-2xl text-violet-950">{{ label }}</h2>
    <fieldset :disabled="busy" class="mt-4 min-w-0">
      <form class="flex items-end gap-2" @submit.prevent="add">
        <label class="min-w-0 flex-1 text-sm font-medium">New task<input v-model="draft" required maxlength="1000" class="planner-input" placeholder="What needs doing?" /></label>
        <button class="planner-action" :disabled="editing !== null"><ActionIcon name="list" class="mr-1" />Add</button>
      </form>
      <ul v-if="tasks.length || meetings.length" class="mt-3 divide-y divide-violet-100">
        <li v-for="(task,i) in tasks" :key="i" class="py-1">
          <form v-if="editing === i" class="space-y-2 py-2" @submit.prevent="edited.trim() && update(i,{text:edited.trim()},() => editing = null)">
            <label class="text-sm">Edit task<input v-model="edited" required class="planner-input" /></label>
            <button class="planner-action">Save task</button>
            <button type="button" class="planner-link ml-3" @click="editing = null">Cancel</button>
          </form>
          <div v-else class="flex items-center gap-2 text-sm">
            <label class="flex min-h-11 min-w-0 flex-1 items-center gap-2">
              <input type="checkbox" class="rounded text-violet-700" :checked="task.done" @change="update(i,{done:$event.target.checked})" />
              <span class="min-w-0 break-words" :class="{ 'line-through text-slate-500': task.done }">{{ task.text }}</span>
            </label>
            <button class="planner-link" :disabled="editing !== null" @click="edit(i)">Edit</button>
            <button class="planner-link" :disabled="editing !== null" @click="remove(i)">Delete</button>
          </div>
        </li>
        <MeetingTaskRows :meetings="meetings" :disabled="busy" @change="items => save('meetings', items)" />
      </ul>
      <p v-else class="mt-3 text-sm text-slate-600">No tasks yet.</p>
      <PlannerMeetings :date="date" :meetings="meetings" :busy="busy" @busy="value => { busy = value; emit('busy', value); }" @save="(items, done) => save('meetings', items, done)" />
      <form class="mt-5 border-t border-violet-100 pt-3" @submit.prevent="save('notes',notes)">
        <label class="text-sm font-semibold">Day notes<textarea v-model="notes" class="planner-input" rows="2" /></label>
        <button class="planner-link" :disabled="notes === (plan?.notes ?? '')"><ActionIcon name="notes" class="mr-1" />Save notes</button>
      </form>
    </fieldset>
    <p aria-live="polite" class="text-sm text-violet-900">{{ busy ? 'Saving…' : message }}</p>
    <button v-if="conflict" class="planner-link" @click="router.reload()">Refresh planner</button>
  </section>
</template>

<style>
.planner-input { @apply mt-1 block w-full min-w-0 rounded-xl border-violet-200 bg-white text-base text-slate-900 focus:border-violet-500 focus:ring-violet-500; }
.planner-action { @apply min-h-11 rounded-xl bg-violet-200 px-4 font-semibold text-violet-950 hover:bg-violet-300 disabled:opacity-50; }
.planner-link { @apply min-h-11 inline-flex items-center text-sm font-medium text-violet-800 underline decoration-violet-300 underline-offset-4 disabled:opacity-50; }
</style>
