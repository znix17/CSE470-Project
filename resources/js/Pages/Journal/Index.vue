<script setup>
import ActionIcon from '@/Components/ActionIcon.vue';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
defineOptions({ layout: AuthenticatedLayout });
import { usePage, Link, router } from '@inertiajs/vue3'
import axios from 'axios';
import { ref, watch } from 'vue'

const page = usePage()

// journals from backend
const journals = ref(page.props.journals)

// 🔍 search state (from backend filters)
const search = ref(page.props.filters?.search || '')

// ⭐ favorites filter
const showFavorites = ref(page.props.filters?.favorites || false)

// 🔃 sort state
const sort = ref(page.props.filters?.sort || 'newest')

// refetch journals when filters change
watch([search, showFavorites, sort], () => {
  router.get(
    route('journals.index'),
    {
      search: search.value,
      favorites: showFavorites.value ? 1 : null,
      sort: sort.value,
    },
    {
      preserveState: true,
      replace: true,
      onSuccess: (page) => {
        journals.value = page.props.journals
      },
    }
  )
})

// ⭐ Toggle favorite
const toggleFavorite = async (journal) => {
  try {
    const { data } = await axios.post(route('journals.toggleFavorite', journal.id))
    if (showFavorites.value && !data.favorite) {
      journals.value = journals.value.filter(book => book.id !== journal.id)
    }
    journal.favorite = data.favorite
  } catch (err) {
    console.error(err)
    alert('Failed to toggle favorite')
  }
}
</script>

<template>
  <div class="page-shell">
    <div class="min-w-0">
      <h1 class="text-3xl font-serif font-semibold mb-6">
        Journal bookshelf
      </h1>

      <!-- 🔍 Search -->
      <input
        v-model="search"
        type="text"
        placeholder="Search journals by title..."
        class="w-full mb-4 px-4 py-2 rounded-full border border-gray-200
               bg-white/70 backdrop-blur focus:outline-none focus:ring-2 focus:ring-indigo-300"
      />

      <!-- Filters -->
      <div class="flex flex-wrap gap-2 mb-6 items-center">
        <!-- ⭐ Favorites toggle -->
        <button
          @click="showFavorites = !showFavorites"
          class="px-3 py-1 rounded-full text-xs border transition
                 focus:outline-none"
          :class="showFavorites
            ? 'bg-yellow-400 text-white border-yellow-400'
            : 'bg-white/70 border-gray-200 text-gray-700'"
        >
          ⭐ Favorites
        </button>

        <!-- 🔃 Sort dropdown -->
        <div class="flex items-center gap-1 text-xs">
          <label for="sort" class="text-gray-600 text-xs">Sort:</label>
          <select
            id="sort"
            v-model="sort"
            class="px-2 py-1 text-xs rounded-full border border-gray-200
                   bg-white/70 backdrop-blur focus:outline-none focus:ring-1 focus:ring-indigo-300
                   shadow-sm"
          >
            <option value="newest">Newest first</option>
            <option value="oldest">Oldest first</option>
            <option value="favorites">Favorites first</option>
          </select>
        </div>

        <!-- Create new journal -->
        <Link
          :href="route('journals.create')"
          class="ml-auto px-3 py-1 rounded-full bg-white/70 border border-gray-200
                 text-gray-700 hover:bg-white hover:shadow text-xs transition"
        >
          <ActionIcon name="pen" class="mr-1" />Create New Journal
        </Link>
      </div>

      <!-- Journals Grid -->
      <div class="grid gap-5 min-[480px]:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        <div
          v-for="journal in journals"
          :key="journal.id"
          class="relative min-w-0 rounded-r-2xl rounded-l-md border border-l-[10px] border-violet-200 border-l-violet-300 shadow-sm"
          :class="['bg-violet-50','bg-rose-50','bg-indigo-50'][journal.id % 3]"
        >
          <Link :href="route('journals.show', journal.id)" class="flex min-h-40 flex-col justify-between gap-6 rounded-r-2xl p-5 text-violet-950 hover:shadow-md">
            <h2 class="break-words pr-8 font-serif text-2xl">{{ journal.title }}</h2>
            <span class="text-sm">{{ journal.entries_count }} {{ journal.entries_count === 1 ? 'page' : 'pages' }}</span>
          </Link>
          <button type="button" :aria-label="'Favorite ' + journal.title" :aria-pressed="!!journal.favorite"
            class="absolute right-1 top-1 h-11 w-11 rounded-full text-2xl text-violet-800" @click="toggleFavorite(journal)">
            {{ journal.favorite ? '★' : '☆' }}
          </button>
        </div>
      </div>

      <!-- Empty State -->
      <p v-if="!journals.length" class="text-center text-gray-500 italic mt-10">
        {{ search || showFavorites ? 'No journals match your filters.' : 'Create a journal to start your bookshelf.' }}
      </p>
    </div>
  </div>
</template>
