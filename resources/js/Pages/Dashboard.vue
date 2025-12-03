<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { Link } from '@inertiajs/vue3';

</script>

<template>
  <Head title="Dashboard" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">Dashboard</h2>
    </template>

    <div class="py-12">
      <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
        <!-- Greeting -->
        <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg p-6 mb-6">
          <h1 class="text-2xl font-bold">Greetings |˶˙ᵕ˙ ﾉﾞ! {{ $page.props.auth.user.name }}!</h1>
          <p class="text-gray-600 mt-2">Ready to take on the day? ٩(^ᗜ^ )و ´-</p>
        </div>

        <!-- Quick Access Tabs -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
          <!-- Plan Your Day -->
          <div class="group bg-white p-6 rounded-lg shadow hover:shadow-lg cursor-pointer transition">
            <div class="text-lg font-semibold mb-2">Plan Your Day</div>
            <div class="hidden group-hover:block mt-2 text-gray-600">
              <Link href="/plan/create" class="block hover:underline">Create Today's Plan</Link>
              <Link href="/plan" class="block hover:underline">View Plans</Link>
            </div>
          </div>

          <!-- Schedule -->
          <div class="group bg-white p-6 rounded-lg shadow hover:shadow-lg cursor-pointer transition">
            <div class="text-lg font-semibold mb-2">Schedule</div>
            <div class="hidden group-hover:block mt-2 text-gray-600">
              <Link href="/schedule/create" class="block hover:underline">Create Schedule</Link>
              <Link href="/schedule" class="block hover:underline">View Schedules</Link>
            </div>
          </div>

          <!-- Journal -->
          <div class="group bg-white p-6 rounded-lg shadow hover:shadow-lg cursor-pointer transition">
            <div class="text-lg font-semibold mb-2">Journal</div>
            <div class="hidden group-hover:block mt-2 text-gray-600">
              <Link href="/journal/create" class="block hover:underline">Create New Journal</Link>
              <Link href="/journal" class="block hover:underline">View Journals</Link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>
