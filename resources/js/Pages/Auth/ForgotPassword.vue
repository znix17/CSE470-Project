<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';


defineProps({ status: { type: String } });
const form = useForm({ email: '' });
const submit = () => { form.post(route('password.email')); };
</script>


<template>
<GuestLayout>
<Head title="Forgot Password" />


<div class="mb-6 text-center">
<h2 class="text-xl font-semibold text-slate-800">Forgot your password?</h2>
<p class="text-sm text-slate-500 mt-1">Enter your account email and we'll send a reset link.</p>
</div>


<div v-if="status" class="mb-4 text-sm font-medium text-green-600">{{ status }}</div>


<form @submit.prevent="submit" class="space-y-4">
<div>
<InputLabel for="email" value="Email" />
<TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" required autofocus autocomplete="username" />
<InputError class="mt-2" :message="form.errors.email" />
</div>


<div class="pt-2">
<PrimaryButton :class="{ 'opacity-60': form.processing }" :disabled="form.processing" class="w-full">Email Password Reset Link</PrimaryButton>
</div>


<p class="text-center text-sm text-slate-500">Remembered? <Link :href="route('login')" class="text-indigo-600 hover:underline">Log in</Link></p>
</form>
</GuestLayout>
</template>