<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import { ref, watch, onBeforeUnmount } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

defineOptions({ layout: AuthenticatedLayout });
const props = defineProps({ journal: Object, entry: Object, pageNumber: Number, pageCount: Number });
const writing = ref(!props.entry);
const form = useForm({ content: '', image: null });
const photoInput = ref(null);
const preview = ref('');
const dateLabel = date => new Date(date).toLocaleDateString(undefined, { weekday: 'long', month: 'long', day: 'numeric', year: 'numeric' });

function selectPhoto(file) {
  if (preview.value) URL.revokeObjectURL(preview.value);
  preview.value = '';
  form.image = null;
  form.clearErrors('image');
  if (!file || file.size > 4 * 1024 * 1024) {
    photoInput.value.value = '';
    if (file) form.setError('image', 'Choose a photo of 4 MB or less.');
    return;
  }
  form.image = file;
  preview.value = URL.createObjectURL(file);
}

onBeforeUnmount(() => {
  if (preview.value) URL.revokeObjectURL(preview.value);
});
const favorite = ref(false);
const savingFavorite = ref(false);
const message = ref('');

watch(() => props.entry, entry => {
  favorite.value = !!entry?.favorite;
  message.value = '';
}, { immediate: true });

function pageUrl(number) {
  return route('journals.show', { journal: props.journal.id, page: number });
}

function savePage() {
  form.post(route('journals.entries.store', props.journal.id), {
    forceFormData: true,
    onSuccess: () => {
      form.reset();
      selectPhoto(null);
      writing.value = false;
    },
  });
}

async function toggleFavorite() {
  const id = props.entry.id;
  savingFavorite.value = true;
  try {
    const { data } = await axios.post(route('entries.toggleFavorite', id));
    if (props.entry?.id === id) favorite.value = !!data.favorite;
  } catch {
    message.value = 'Could not save your favorite. Please try again.';
  } finally {
    savingFavorite.value = false;
  }
}
</script>

<template>
  <Head :title="journal.title" />
  <div class="page-shell max-w-4xl">
    <header class="page-heading diary-heading">
      <h1 class="page-title">{{ journal.title }}</h1>
      <button v-if="!writing" class="schedule-action" @click="writing = true"><ActionIcon name="pen" class="mr-1" />Write a page</button>
    </header>

    <section class="book-paper">
      <form v-show="writing" class="space-y-4" @submit.prevent="savePage">
        <p class="font-serif text-lg text-violet-900">{{ dateLabel(Date.now()) }}</p>
        <textarea v-model="form.content" aria-label="Diary entry" rows="6" class="diary-lines" placeholder="Dear diary…" />
        <img v-if="preview" :src="preview" class="diary-photo" alt="Selected photo" />
        <div class="flex flex-wrap items-center gap-3">
          <label class="relative inline-flex min-h-11 cursor-pointer items-center rounded-full border border-violet-200 bg-violet-50 px-4 text-sm text-violet-950 focus-within:ring-2 focus-within:ring-violet-500">
            {{ preview ? 'Change photo' : '+ Add photo' }}
            <input ref="photoInput" type="file" accept="image/*" class="absolute inset-0 w-full cursor-pointer opacity-0"
              :disabled="form.processing" @change="selectPhoto($event.target.files[0])" />
          </label>
          <button v-if="preview" type="button" class="schedule-link" :disabled="form.processing" @click="selectPhoto(null)">Remove photo</button>
        </div>
        <p v-for="(error, key) in form.errors" :key="key" role="alert" class="text-sm text-rose-800">{{ error }}</p>
        <div class="flex flex-wrap items-center gap-4">
          <button class="schedule-action" :disabled="form.processing || !(form.content.trim() || form.image)"><ActionIcon name="pen" class="mr-1" />Save page</button>
          <button v-if="entry" type="button" class="schedule-link" :disabled="form.processing" @click="writing = false">Back to reading</button>
        </div>
      </form>
      <article v-if="!writing && entry" :key="entry.id">
        <header class="flex items-start justify-between gap-3 border-b border-violet-100 pb-4">
          <div class="min-w-0">
            <p class="mb-2 text-sm text-slate-600">{{ dateLabel(entry.created_at) }}</p>
            <h2 v-if="entry.title && entry.title !== 'Untitled Entry'" class="break-words font-serif text-3xl">{{ entry.title }}</h2>
          </div>
          <button type="button" aria-label="Favorite page" :aria-pressed="favorite" :disabled="savingFavorite"
            class="h-11 w-11 shrink-0 rounded-full bg-amber-50 text-2xl text-amber-800" @click="toggleFavorite">{{ favorite ? '★' : '☆' }}</button>
        </header>
        <p v-if="message" role="alert">{{ message }}</p>
        <p v-if="entry.content" class="my-5 font-serif text-lg whitespace-pre-wrap break-words leading-8">{{ entry.content }}</p>
        <img v-if="entry.image_path" :src="route('entries.image', entry.id)" alt="Photo attached to this entry" class="diary-photo mt-5" />
        <nav aria-label="Book pages" class="mt-8 grid grid-cols-[3rem_1fr_3rem] items-center border-t border-violet-100 pt-4 text-center">
          <Link v-if="pageNumber > 1" :href="pageUrl(pageNumber - 1)" class="turn-page" aria-label="Previous entry" title="Previous entry">←</Link>
          <span class="col-start-2 text-sm text-slate-600">Page {{ pageNumber }} of {{ pageCount }}</span>
          <Link v-if="pageNumber < pageCount" :href="pageUrl(pageNumber + 1)" class="turn-page justify-self-end" aria-label="Next entry" title="Next entry">→</Link>
        </nav>
      </article>
    </section>
  </div>
</template>

<style scoped>
@media (max-width: 419px) {
  .diary-heading { @apply items-start gap-y-3; }
}
.book-paper { @apply min-w-0 rounded-r-3xl rounded-l-lg border border-l-4 min-[420px]:border-l-8 border-violet-200 bg-amber-50/90 p-4 text-slate-900 shadow-md sm:p-9; }
.diary-lines {
  @apply block w-full resize-y rounded-md border-0 bg-transparent px-2 py-0 font-serif text-lg leading-8 placeholder:text-slate-500 focus:ring-violet-300;
  background-image: repeating-linear-gradient(transparent 0 31px, #ddd6ee 31px 32px);
}
.diary-photo { @apply block max-h-96 mx-auto max-w-full rounded-sm border-4 border-white bg-white object-contain shadow-sm; }
.turn-page { @apply grid h-11 w-11 place-items-center rounded-full bg-violet-100 text-xl text-violet-950 hover:bg-violet-200; }
</style>
