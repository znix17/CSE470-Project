<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import { ref } from 'vue';
import { useForm } from '@inertiajs/vue3';

const props = defineProps({ goals: Array });
const form = useForm({ weekly_goals: props.goals.map(g => ({ text: g.text ?? g, done: !!g.done })) });
const open = ref(false);
function save() {
  form.transform(data => ({ weekly_goals: data.weekly_goals.filter(g => g.text.trim()) }))
    .post(route('plan.weekly.store'), { preserveScroll: true });
}
</script>

<template>
  <section class="mt-5 rounded-2xl border border-pink-200 bg-pink-50 p-4 text-slate-900">
    <button type="button" class="flex w-full items-center justify-between text-left font-semibold" :aria-expanded="open" @click="open = !open">
      Weekly goals <span aria-hidden="true">{{ open ? '−' : '+' }}</span>
    </button>
    <form v-if="open" class="mt-3 space-y-2" @submit.prevent="save">
      <fieldset :disabled="form.processing" class="space-y-2">
        <div v-for="(goal,i) in form.weekly_goals" :key="i" class="flex items-center gap-2">
          <input v-model="goal.done" type="checkbox" :aria-label="'Complete goal ' + (i+1)" />
          <input v-model="goal.text" :aria-label="'Goal ' + (i+1)" class="min-w-0 flex-1 rounded-lg border-pink-200" />
          <button type="button" class="p-2" :aria-label="'Remove goal ' + (i+1)" @click="form.weekly_goals.splice(i,1)">×</button>
        </div>
        <button type="button" class="rounded-lg bg-white px-3 py-2" @click="form.weekly_goals.push({text:'',done:false})"><ActionIcon name="list" class="mr-1" />Add goal</button>
        <button class="ml-2 rounded-lg bg-pink-200 px-3 py-2">Save goals</button>
      </fieldset>
      <p role="status" class="text-sm">{{ Object.values(form.errors)[0] || (form.recentlySuccessful ? 'Goals saved.' : '') }}</p>
    </form>
  </section>
</template>
