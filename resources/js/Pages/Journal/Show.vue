<template>
  <div class="min-h-screen bg-gradient-to-br from-rose-50 via-purple-50 to-indigo-50 py-10 px-4">
    
    <!-- Header -->
    <div class="max-w-4xl mx-auto flex items-center justify-between mb-8">
      <h1 class="text-3xl font-serif font-semibold text-gray-800 truncate">
        {{ journal.title }}
      </h1>

      <!-- Dashboard Button -->
      <Link
        href="/dashboard"
        class="text-sm px-4 py-2 rounded-full bg-white/70 backdrop-blur border border-gray-200
               text-gray-700 hover:bg-white hover:shadow transition"
      >
        ← Dashboard
      </Link>
    </div>

    <!-- Add Entry Form -->
    <form
      @submit.prevent="addEntry"
      class="max-w-4xl mx-auto bg-white/80 backdrop-blur-md rounded-2xl p-6 shadow-sm border border-gray-200 mb-10 space-y-4"
    >
      <input
        v-model="newEntry.title"
        placeholder="Entry title"
        class="w-full border-0 border-b border-gray-300 focus:ring-0 focus:border-indigo-400
               bg-transparent text-lg font-medium placeholder-gray-400"
      />
      <textarea
        v-model="newEntry.content"
        rows="4"
        placeholder="Write your thoughts..."
        class="w-full border border-gray-200 rounded-xl p-3 focus:ring-indigo-300
               bg-white/70 placeholder-gray-400"
      />
      <div class="flex items-center justify-between">
        <input type="file" @change="onFileChange" class="text-sm text-gray-500" />
        <button
          class="px-5 py-2 rounded-full bg-indigo-400 text-white text-sm
                 hover:bg-indigo-500 transition shadow-sm"
          :disabled="processing"
        >
          Add Entry
        </button>
      </div>
    </form>

    <!-- Entries List -->
    <div class="max-w-4xl mx-auto space-y-6">
      <article
        v-for="entry in journal.entries"
        :key="entry.id"
        class="bg-white/90 rounded-3xl shadow-md border border-gray-200 overflow-hidden transition hover:shadow-lg"
      >
        <!-- Image -->
        <img
          v-if="entry.image_path"
          :src="`/storage/${entry.image_path}`"
          class="w-full h-64 sm:h-72 object-cover"
        />

        <!-- Text -->
        <div class="p-6">
          <h2 class="text-2xl font-serif font-semibold text-gray-800 mb-2">
            {{ entry.title || 'Untitled Entry' }}
          </h2>
          <p class="text-gray-700 leading-relaxed whitespace-pre-line">
            {{ entry.content }}
          </p>
          <p class="text-gray-400 text-xs mt-3">
            Created: {{ new Date(entry.created_at).toLocaleDateString() }}
          </p>
        </div>
      </article>

      <!-- Empty State -->
      <p v-if="!journal.entries.length" class="text-center text-gray-500 italic mt-10">
        No entries yet. Start writing 🌱
      </p>
    </div>
  </div>
</template>

<script setup>
import { reactive, ref } from 'vue';
import { router, Link, usePage } from '@inertiajs/vue3';

const journal = usePage().props.journal;
const processing = ref(false);

const newEntry = reactive({
  title: '',
  content: '',
  image: null,
});

const onFileChange = (e) => {
  newEntry.image = e.target.files[0];
};

const addEntry = () => {
  if (processing.value) return;
  processing.value = true;

  const formData = new FormData();
  formData.append('title', newEntry.title);
  formData.append('content', newEntry.content);
  if (newEntry.image) formData.append('image', newEntry.image);

  router.post(route('journals.entries.store', journal.id), formData, {
    forceFormData: true,
    preserveScroll: true,
    onSuccess: (page) => {
      // Refresh journal entries without a full page reload
      journal.entries = page.props.journal.entries;
    },
    onFinish: () => {
      newEntry.title = '';
      newEntry.content = '';
      newEntry.image = null;
      processing.value = false;
    },
  });
};
</script>
