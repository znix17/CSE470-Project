<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import AuthField from '@/Components/AuthField.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

defineProps({ canResetPassword: Boolean, status: String });
const form = useForm({ email: '', password: '', remember: false });
function submit() {
  form.post(route('login'), { onFinish: () => form.reset('password') });
}
</script>

<template>
  <Head title="Log in" />
  <GuestLayout>
    <h1 class="mb-5 font-serif text-3xl text-violet-950">Log in</h1>
    <p v-if="status" role="status" class="mb-4 text-sm text-emerald-800">{{ status }}</p>
    <form class="space-y-4" @submit.prevent="submit">
      <AuthField id="email" v-model="form.email" label="Email" type="email" autocomplete="username" :error="form.errors.email" />
      <AuthField id="password" v-model="form.password" label="Password" type="password" autocomplete="current-password" :error="form.errors.password" />
      <div class="flex flex-wrap items-center justify-between gap-x-3">
        <label class="inline-flex min-h-11 items-center gap-2 text-sm"><input v-model="form.remember" type="checkbox" class="rounded text-violet-700" />Remember me</label>
        <Link v-if="canResetPassword" :href="route('password.request')" class="guest-link">Forgot password?</Link>
      </div>
      <button class="guest-primary" :disabled="form.processing">Log in</button>
    </form>
    <Link :href="route('register')" class="guest-link mt-2">Create an account</Link>
  </GuestLayout>
</template>
