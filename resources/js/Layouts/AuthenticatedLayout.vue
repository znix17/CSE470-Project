<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed, ref, watch } from 'vue';
import ActionIcon from '@/Components/ActionIcon.vue';
import logo from '@/assets/logo.svg';
import { useTheme } from '@/Stores/theme';

const page = usePage();
const { theme, toggle } = useTheme();
const themeLabel = computed(() => theme.value === 'dark' ? 'Switch to light mode' : 'Switch to dark mode');
const links = [
  { name: 'Today', href: '/dashboard' },
  { name: 'Planner', href: '/plan/create' },
  { name: 'Schedule', href: '/schedule' },
  { name: 'Journal', href: '/journals' },
  { name: 'Insights', href: '/mood' },
];
const path = computed(() => page.url.split(/[?#]/)[0].replace(/\/$/, ''));
const sectionIndex = computed(() => links.findIndex(({ href }) =>
  path.value === href || path.value.startsWith(href + '/')
));
const accountMenu = ref(null);
function closeAccountMenu() {
  if (accountMenu.value) accountMenu.value.open = false;
}
watch(path, closeAccountMenu);
const neighbors = computed(() => {
  const index = sectionIndex.value;
  if (index < 0) return { previous: links[0] };
  const section = links[index];
  return {
    previous: path.value === section.href ? links[index - 1] : section,
    next: links[index + 1],
  };
});
</script>

<template>
  <div class="min-h-screen bg-gradient-to-br from-indigo-50 via-purple-50 to-pink-50 text-slate-900 dark:text-slate-100 dark:from-gray-950 dark:via-slate-900 dark:to-gray-900">
    <header class="border-b border-violet-100 bg-white/80 dark:border-gray-700 dark:bg-gray-800 dark:text-white">
      <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-2 px-4 py-3 sm:px-6 lg:px-8">
        <Link href="/dashboard" class="flex items-center gap-2 font-serif text-2xl font-semibold tracking-tight"><img :src="logo" alt="" class="h-8 w-8" />LifeSync</Link>
        <nav aria-label="Main navigation" class="order-last grid w-full grid-cols-5 border-t pt-2 text-center text-xs sm:text-sm lg:order-none lg:flex lg:w-auto lg:border-0 lg:pt-0">
          <Link v-for="(link, index) in links" :key="link.href" :href="link.href"
            :aria-current="index === sectionIndex ? 'page' : undefined"
            class="flex min-h-11 items-center justify-center rounded-lg px-1 py-2 font-medium lg:px-4"
            :class="index === sectionIndex ? 'bg-violet-100 text-violet-950 dark:bg-violet-900 dark:text-violet-100' : 'hover:bg-violet-50 dark:hover:bg-gray-700'">
            {{ link.name }}
          </Link>
        </nav>
        <div class="flex items-center gap-2">
          <button type="button" class="grid h-11 w-11 place-items-center rounded-full border border-violet-200 bg-violet-50 text-xl text-violet-900 hover:bg-violet-100"
            :aria-label="themeLabel" :title="themeLabel" @click="toggle">
            <ActionIcon :name="theme === 'dark' ? 'sun' : 'moon'" />
          </button>
          <details ref="accountMenu" class="account-menu relative"
          @focusout="!$event.currentTarget.contains($event.relatedTarget) && closeAccountMenu()"
          @keydown.esc="closeAccountMenu(); accountMenu.querySelector('summary').focus()">
          <summary class="flex min-h-11 cursor-pointer list-none items-center gap-2 rounded-full border border-violet-200 bg-violet-50 px-3 text-sm font-medium text-violet-950">
            Account
          </summary>
          <div class="absolute right-0 z-20 mt-1 grid w-40 rounded-2xl border border-violet-200 bg-white p-1 text-sm text-violet-950 shadow-lg">
            <Link href="/profile" class="account-item" @click="closeAccountMenu">Profile</Link>

            <Link href="/logout" method="post" as="button" class="account-item">Log out</Link>
          </div>
          </details>
        </div>
      </div>
    </header>
    <nav aria-label="Page shortcuts" class="mx-auto flex max-w-7xl items-center justify-between gap-3 px-4 pt-4 sm:px-6 lg:px-8">
      <Link v-if="neighbors.previous" :href="neighbors.previous.href" :aria-label="neighbors.previous.name" :title="neighbors.previous.name" class="page-arrow">
        <span aria-hidden="true" class="arrow-bubble bg-indigo-100">←</span>
      </Link>
      <Link v-if="neighbors.next" :href="neighbors.next.href" :aria-label="neighbors.next.name" :title="neighbors.next.name" class="page-arrow ml-auto">
        <span aria-hidden="true" class="arrow-bubble bg-rose-100">→</span>
      </Link>
    </nav>
    <header v-if="$slots.header" class="mx-auto max-w-7xl px-4 pt-6"><slot name="header" /></header>
    <main><slot /></main>
  </div>
</template>

<style scoped>
.account-item { @apply flex min-h-11 items-center rounded-xl px-3 text-left hover:bg-violet-50 focus-visible:ring-2; }
.account-menu summary::-webkit-details-marker { display: none; }
.page-arrow {
  @apply inline-flex min-h-11 items-center justify-center min-w-11 rounded-full border border-violet-200 bg-white/80 p-1 text-sm font-medium text-violet-950 shadow-sm hover:border-violet-400 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-violet-600 dark:border-violet-800 dark:bg-slate-800 dark:text-violet-100;
}
.arrow-bubble {
  @apply grid h-8 w-8 shrink-0 place-items-center rounded-full text-lg leading-none text-violet-950;
}
</style>
