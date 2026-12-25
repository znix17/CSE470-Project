<template>
  <div class="page-shell">

    <!-- Header -->
    <div class="max-w-4xl mx-auto page-heading">
      <h1 class="text-3xl font-serif font-semibold ">New journal</h1>

      <Link
        href="/journals"
        class="text-sm px-4 py-2 rounded-full bg-white/70 backdrop-blur border border-gray-200
               text-gray-700 hover:bg-white hover:shadow transition"
      >
        ← Bookshelf
      </Link>
    </div>

    <!-- Form -->
    <form
      @submit.prevent="submit"
      class="max-w-4xl mx-auto surface-card space-y-4"
    >
      <input
        v-model="form.title"
        type="text"
        aria-label="Book title" placeholder="Book title" required maxlength="255"
        class="w-full border-0 border-b border-gray-300 focus:ring-0 focus:border-indigo-400
               bg-transparent text-lg font-medium placeholder-gray-400"
      />

      <p v-if="form.errors.title" role="alert">{{ form.errors.title }}</p>
      <button
        class="px-6 py-2 rounded-full bg-indigo-400 text-white text-sm hover:bg-indigo-500 transition shadow-sm"
        :disabled="form.processing"
      >
        <ActionIcon name="pen" class="mr-1" />Create Journal
      </button>
    </form>
  </div>
</template>

<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
defineOptions({ layout: AuthenticatedLayout });
import { useForm, Link } from '@inertiajs/vue3';
import { useTheme } from '@/Stores/theme';

const { theme, toggle } = useTheme();
const form = useForm({ title: '' });

const submit = () => {
  form.post(route('journals.store'));
};
</script>
