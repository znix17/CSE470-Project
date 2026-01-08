<script setup>
import { usePage, Link } from '@inertiajs/vue3'

const journals = usePage().props.journals
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-rose-50 via-purple-50 to-indigo-50 py-10 px-4">
    <div class="max-w-4xl mx-auto">
      <h1 class="text-3xl font-serif font-semibold text-gray-800 mb-6">Your Journals</h1>

      
      <div class="mb-6 flex justify-end">
        <Link
          :href="route('journals.create')"
          class="px-4 py-2 rounded-full bg-white/70 backdrop-blur border border-gray-200
                 text-gray-700 hover:bg-white hover:shadow transition"
        >
          + Create New Journal
        </Link>
      </div>

     
      <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div
          v-for="journal in journals"
          :key="journal.id"
          class="bg-white/70 backdrop-blur-md rounded-2xl p-4 shadow-sm border border-gray-100
                 hover:shadow-md transition cursor-pointer flex flex-col justify-between"
        >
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
