<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import AuthField from '@/Components/AuthField.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });
function submit() {
  form.post(route('register'), { onFinish: () => form.reset('password', 'password_confirmation') });
}
</script>

<template>
  <Head title="Create account" />
  <GuestLayout>
    <h1 class="mb-5 font-serif text-3xl text-violet-950">Create account</h1>
    <form class="space-y-4" @submit.prevent="submit">
      <AuthField id="name" v-model="form.name" label="Name" autocomplete="name" :error="form.errors.name" />
      <AuthField id="email" v-model="form.email" label="Email" type="email" autocomplete="username" :error="form.errors.email" />
      <AuthField id="password" v-model="form.password" label="Password" type="password" autocomplete="new-password" :error="form.errors.password"
        hint="Use at least 8 characters with uppercase and lowercase letters, a number, and a symbol." />
      <AuthField id="password_confirmation" v-model="form.password_confirmation" label="Confirm password" type="password" autocomplete="new-password" :error="form.errors.password_confirmation" />
      <button class="guest-primary" :disabled="form.processing">Create account</button>
    </form>
    <Link :href="route('login')" class="guest-link mt-2">Log in</Link>
  </GuestLayout>
</template>
