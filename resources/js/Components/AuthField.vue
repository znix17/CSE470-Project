<script setup>
import { ref } from 'vue';

const props = defineProps({
  id: String, label: String, type: { type: String, default: 'text' },
  autocomplete: String, error: String, hint: String,
});
const model = defineModel({ type: String, required: true });
const visible = ref(false);
</script>

<template>
  <div>
    <label :for="id" class="text-sm font-medium">{{ label }}</label>
    <div class="relative mt-1">
      <svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"
        class="pointer-events-none absolute left-3 top-3.5 h-5 w-5 text-violet-700">
        <g v-if="type === 'email'"><rect x="3" y="5" width="18" height="14" rx="3"/><path d="m4 7 8 6 8-6"/></g>
        <g v-else-if="type === 'password'"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></g>
        <g v-else><circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/></g>
      </svg>
      <input :id="id" v-model="model" :name="id" :type="visible ? 'text' : type" :autocomplete="autocomplete" required
        :aria-invalid="!!error" :aria-describedby="[hint && id + '-hint', error && id + '-error'].filter(Boolean).join(' ') || undefined"
        class="min-h-12 w-full rounded-xl border-violet-200 pl-10 text-base focus:border-violet-600 focus:ring-violet-600"
        :class="{ 'pr-16': type === 'password' }" />
      <button v-if="props.type === 'password'" type="button" :aria-label="(visible ? 'Hide ' : 'Show ') + label.toLowerCase()"
        :aria-controls="id" class="absolute inset-y-0 right-0 min-w-14 rounded-r-xl text-sm font-semibold text-violet-800"
        @click="visible = !visible">{{ visible ? 'Hide' : 'Show' }}</button>
    </div>
    <p v-if="hint" :id="id + '-hint'" class="mt-1 text-sm text-slate-600">{{ hint }}</p>
    <p v-if="error" :id="id + '-error'" role="alert" class="mt-1 text-sm text-rose-800">{{ error }}</p>
  </div>
</template>
