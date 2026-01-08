<template>
  <div class="min-h-screen bg-gradient-to-br from-rose-50 via-purple-50 to-indigo-50 py-10">

    <!-- Header -->
    <div class="max-w-4xl mx-auto flex items-center justify-between px-6 mb-8">
      <h1 class="text-3xl font-serif font-semibold text-gray-800">Create New Journal</h1>

      <Link
        href="/dashboard"
        class="text-sm px-4 py-2 rounded-full bg-white/70 backdrop-blur border border-gray-200
               text-gray-700 hover:bg-white hover:shadow transition"
      >
        ← Dashboard
      </Link>
    </div>

    <!-- Form -->
    <form
      @submit.prevent="submit"
      class="max-w-4xl mx-auto bg-white/80 backdrop-blur-md rounded-2xl p-6 shadow-sm border border-gray-200 space-y-4"
    >
      <input
        v-model="form.title"
        type="text"
        placeholder="Journal Title"
        class="w-full border-0 border-b border-gray-300 focus:ring-0 focus:border-indigo-400
               bg-transparent text-lg font-medium placeholder-gray-400"
      />

      <button
        class="px-6 py-2 rounded-full bg-indigo-400 text-white text-sm hover:bg-indigo-500 transition shadow-sm"
        :disabled="form.processing"
      >
        Create Journal
      </button>
    </form>
  </div>
</template>

<script setup>
import { useForm, Link } from '@inertiajs/vue3';
import { useTheme } from '@/Stores/theme';

const { theme, toggle } = useTheme();
const form = useForm({ title: '' });

const submit = () => {
  form.post(route('journals.store'));
};
</script>
