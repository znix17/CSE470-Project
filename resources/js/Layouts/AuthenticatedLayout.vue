<script setup>
import { ref } from 'vue'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
import NavLink from '@/Components/NavLink.vue'
import { Link } from '@inertiajs/vue3'
import axios from 'axios'

// Theme store
import { useTheme } from '@/Stores/theme'

const showingNavigationDropdown = ref(false)

// User logout
const logout = async () => {
  try {
    await axios.post(route('logout'))
  } finally {
    showingNavigationDropdown.value = false
    // SPA safe logout
    window.location.replace('/login')
  }
}

// Theme toggle
const { theme, toggle } = useTheme()
const toggleTheme = () => {
  toggle()
}
</script>

<template>
  <div class="min-h-screen bg-gray-100 dark:bg-gray-900 transition-colors duration-300">
    <!-- Navigation -->
    <nav class="border-b border-gray-100 dark:border-gray-700 bg-white dark:bg-gray-800">
      <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 justify-between">
          <div class="flex items-center">
            <!-- Logo -->
            <div class="flex shrink-0 items-center">
              <Link :href="route('dashboard')">
                <ApplicationLogo class="block h-9 w-auto fill-current text-gray-800 dark:text-white" />
              </Link>
            </div>

            <!-- Desktop Navigation Links -->
            <div class="hidden space-x-8 sm:-my-px sm:ml-10 sm:flex">
              <NavLink :href="route('dashboard')" :active="route().current('dashboard')">
                Dashboard
              </NavLink>
            </div>
          </div>

          <!-- Desktop Right Controls -->
          <div class="hidden sm:flex sm:items-center sm:ml-6 space-x-3">
            <!-- Theme Toggle Small Icon -->
            <button
              @click="toggleTheme"
              class="p-2 rounded-full bg-gray-200 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-300 dark:hover:bg-gray-600 transition"
              :title="theme === 'dark' ? 'Switch to Light' : 'Switch to Dark'"
            >
              <span v-if="theme === 'dark'">🌙</span>
              <span v-else>☀️</span>
            </button>

            <!-- User Dropdown -->
            <div class="relative">
              <button
                @click="showingNavigationDropdown = !showingNavigationDropdown"
                class="inline-flex items-center rounded-md bg-white dark:bg-gray-800 px-3 py-2 text-sm font-medium text-gray-500 dark:text-gray-200 hover:text-gray-700 dark:hover:text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
              >
                {{ $page.props.auth.user.name }}
                <svg class="ml-2 -mr-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                </svg>
              </button>

              <!-- Dropdown Menu -->
              <div
                v-show="showingNavigationDropdown"
                @click.away="showingNavigationDropdown = false"
                class="absolute right-0 z-50 mt-2 w-48 origin-top-right rounded-md bg-white dark:bg-gray-800 py-1 shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none"
              >
                <Link
                  :href="route('profile.edit')"
                  class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700"
                  @click="showingNavigationDropdown = false"
                >
                  Profile
                </Link>

                <button
                  @click="logout"
                  class="w-full text-left block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-100 dark:hover:bg-gray-700"
                >
                  Log Out
                </button>
              </div>
            </div>
          </div>

          <!-- Mobile Hamburger -->
          <div class="flex items-center sm:hidden">
            <button
              @click="showingNavigationDropdown = !showingNavigationDropdown"
              class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 dark:text-gray-200 hover:text-gray-500 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none"
            >
              <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
              </svg>
            </button>
          </div>
        </div>
      </div>

      <!-- Mobile Menu -->
      <div v-show="showingNavigationDropdown" class="sm:hidden" @click.away="showingNavigationDropdown = false">
        <div class="pt-2 pb-3 space-y-1">
          <NavLink :href="route('dashboard')" :active="route().current('dashboard')" class="block pl-3 pr-4 py-2 text-base font-medium">
            Dashboard
          </NavLink>
        </div>

        <div class="pt-4 pb-3 border-t border-gray-200 dark:border-gray-700">
          <div class="flex items-center px-4">
            <div>
              <div class="text-base font-medium text-gray-800 dark:text-gray-200">
                {{ $page.props.auth.user.name }}
              </div>
              <div class="text-sm font-medium text-gray-500 dark:text-gray-400">
                {{ $page.props.auth.user.email }}
              </div>
            </div>
          </div>

          <div class="mt-3 space-y-1">
            <Link
              :href="route('profile.edit')"
              class="block px-4 py-2 text-base font-medium text-gray-500 dark:text-gray-200 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700"
            >
              Profile
            </Link>
            <button
              @click="logout"
              class="w-full text-left block px-4 py-2 text-base font-medium text-gray-500 dark:text-gray-200 hover:text-gray-800 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-gray-700"
            >
              Log Out
            </button>
          </div>
        </div>
      </div>
    </nav>

    <!-- Page Heading -->
    <header v-if="$slots.header" class="bg-white dark:bg-gray-800 shadow">
      <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <slot name="header" />
      </div>
    </header>

    <!-- Page Content -->
    <main class="relative">
      <slot />
    </main>
  </div>
</template>

<style scoped>
/* Smooth dropdown animation */
.origin-top-right {
  transform-origin: top right;
}
</style>
