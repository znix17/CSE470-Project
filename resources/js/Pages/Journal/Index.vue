<script setup>
import { usePage, Link, router } from '@inertiajs/vue3'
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
    const res = await fetch(`/journals/${journal.id}/favorite`, {
      method: 'POST',
      headers: {
        'X-CSRF-TOKEN': document
          .querySelector('meta[name="csrf-token"]')
          .getAttribute('content'),
        'Accept': 'application/json',
      },
    })

    if (!res.ok) throw new Error('Failed to toggle favorite')

    const data = await res.json()
    journal.favorite = data.favorite
  } catch (err) {
    console.error(err)
    alert('Failed to toggle favorite')
  }
}
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-rose-50 via-purple-50 to-indigo-50 py-10 px-4">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-3xl font-serif font-semibold text-gray-800 mb-6">
        Your Journals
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
          + Create New Journal
        </Link>
      </div>

      <!-- Journals Grid -->
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div
          v-for="journal in journals"
          :key="journal.id"
          class="bg-white/70 backdrop-blur-md rounded-2xl p-4 shadow-sm
                 border border-gray-100 hover:shadow-md transition relative"
        >
          <!-- ⭐ Favorite -->
          <button
            @click.prevent="toggleFavorite(journal)"
            class="absolute top-2 right-2 text-yellow-400 hover:text-yellow-500"
          >
            <svg
              v-if="journal.favorite"
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"
              />
            </svg>

            <svg
              v-else
              xmlns="http://www.w3.org/2000/svg"
              class="h-6 w-6"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l2.194 6.75a1 1 0 00.95.69h7.09c.969 0 1.371 1.24.588 1.81l-5.74 4.177a1 1 0 00-.364 1.118l2.194 6.75c.3.921-.755 1.688-1.538 1.118l-5.74-4.177a1 1 0 00-1.176 0l-5.74 4.177c-.783.57-1.838-.197-1.538-1.118l2.194-6.75a1 1 0 00-.364-1.118L2.227 12.177c-.783-.57-.38-1.81.588-1.81h7.09a1 1 0 00.95-.69l2.194-6.75z"
              />
            </svg>
          </button>

          <div>
            <h2 class="text-lg font-semibold text-gray-800 truncate mb-1">
              {{ journal.title || 'Untitled Journal' }}
            </h2>
            <p class="text-gray-400 text-xs mb-2">
              Created: {{ new Date(journal.created_at).toLocaleDateString() }}
            </p>
          </div>

          <Link
            :href="route('journals.show', journal.id)"
            class="mt-auto text-indigo-600 text-sm hover:underline"
          >
            View Journal
          </Link>
        </div>
      </div>

      <!-- Empty State -->
      <p v-if="!journals.length" class="text-center text-gray-500 italic mt-10">
        You don’t have any journals yet. Start by creating one 🌱
      </p>
    </div>
  </div>
</template>
