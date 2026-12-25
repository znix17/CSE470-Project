<script setup>
import { computed, ref } from 'vue';
import { useForm } from '@inertiajs/vue3';
import { weekdays, toInputTime, toScheduleTime } from '@/scheduleTimes';

const props = defineProps({ scheduleId: Number });
const emit = defineEmits(['saved']);
const dialog = ref(null);
const editingId = ref(null);
const confirming = ref(false);
const form = useForm({ label: '', day: '', start_time: '', end_time: '' });
const invalidRange = computed(() => form.start_time && form.end_time && form.end_time <= form.start_time);

function open(day, slot) {
  editingId.value = slot?.id;
  confirming.value = false;
  form.clearErrors();
  form.label = slot?.label ?? '';
  form.day = day;
  form.start_time = slot ? toInputTime(slot.start_time) : '09:00';
  form.end_time = slot ? toInputTime(slot.end_time) : '10:00';
  dialog.value.showModal();
}

defineExpose({ open });

function save() {
  if (form.processing || invalidRange.value) return;
  const options = {
    preserveScroll: true,
    onSuccess: () => {
      dialog.value.close();
      emit('saved', form.day);
    },
  };
  form.transform(data => ({
    ...data,
    start_time: toScheduleTime(data.start_time),
    end_time: toScheduleTime(data.end_time),
  }));
  if (editingId.value) {
    form.patch(route('schedule.slots.update', [props.scheduleId, editingId.value]), options);
  } else {
    form.post(route('schedule.slots.store', props.scheduleId), options);
  }
}

function remove() {
  if (form.processing) return;
  form.transform(() => ({})).delete(route('schedule.slots.destroy', [props.scheduleId, editingId.value]), {
    preserveScroll: true,
    onSuccess: () => dialog.value.close(),
  });
}
</script>

<template>
  <dialog ref="dialog" aria-labelledby="activity-heading"
    class="m-auto max-h-[90dvh] w-[calc(100%-2rem)] max-w-md overflow-y-auto rounded-3xl bg-white p-5 text-slate-900 shadow-xl backdrop:bg-slate-950/40 dark:bg-slate-800 dark:text-white sm:p-6"
    @cancel="form.processing && $event.preventDefault()">
    <h2 id="activity-heading" class="mb-4 font-serif text-2xl">
      {{ confirming ? 'Remove weekly activity?' : editingId ? 'Edit activity' : 'Add activity' }}
    </h2>
    <div v-if="confirming" class="flex flex-wrap justify-end gap-3">
      <button class="min-h-11 px-3" :disabled="form.processing" @click="confirming = false">Cancel</button>
      <button class="min-h-11 rounded-xl bg-rose-100 px-4 font-semibold text-rose-900" :disabled="form.processing" @click="remove">Remove</button>
    </div>
    <form v-else @submit.prevent="save">
      <fieldset :disabled="form.processing" class="grid min-w-0 gap-4 text-sm font-medium">
        <label>Activity<input v-model="form.label" autofocus class="schedule-input" required maxlength="255" /></label>
        <label>Day<select v-model="form.day" class="schedule-input">
          <option v-for="day in weekdays" :key="day">{{ day }}</option>
        </select></label>
        <div class="grid gap-3 min-[390px]:grid-cols-2">
          <label class="min-w-0">Starts<input v-model="form.start_time" class="schedule-input" type="time" required /></label>
          <label class="min-w-0">Ends<input v-model="form.end_time" class="schedule-input" type="time" required /></label>
        </div>
        <p v-if="invalidRange" role="alert" class="text-rose-700 dark:text-rose-200">Choose an end time after the start.</p>
        <div class="flex flex-wrap items-center justify-end gap-2">
          <button v-if="editingId" type="button" class="mr-auto min-h-11 text-rose-700 dark:text-rose-200" @click="confirming = true">Remove</button>
          <button type="button" class="min-h-11 px-2" @click="dialog.close()">Cancel</button>
          <button class="schedule-action" :disabled="!!invalidRange || !form.label.trim()">Save</button>
        </div>
      </fieldset>
    </form>
    <p v-for="error in form.errors" :key="error" role="alert" class="mt-2 text-sm text-rose-700 dark:text-rose-200">{{ error }}</p>
  </dialog>
</template>
