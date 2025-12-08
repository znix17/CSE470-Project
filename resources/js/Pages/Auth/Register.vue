<script setup>
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';


const form = useForm({ name: '', email: '', password: '', password_confirmation: '' });
const submit = () => {
form.post(route('register'), { onFinish: () => form.reset('password', 'password_confirmation') });
};
</script>


<template>
<GuestLayout>
<Head title="Create account" />


<div class="mb-6 text-center">
<h2 class="text-2xl font-semibold text-slate-800">Get started with LifeSync</h2>
<p class="text-sm text-slate-500 mt-1">A calm place to plan and reflect.</p>
</div>


<form @submit.prevent="submit" class="space-y-4">
<div>
<InputLabel for="name" value="Full name" />
<TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required autocomplete="name" />
<InputError class="mt-2" :message="form.errors.name" />
</div>


<div>
<InputLabel for="email" value="Email" />
<TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" required autocomplete="username" />
<InputError class="mt-2" :message="form.errors.email" />
</div>


<div>
<InputLabel for="password" value="Password" />
<TextInput id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="new-password" />
<InputError class="mt-2" :message="form.errors.password" />
</div>


<div>
<InputLabel for="password_confirmation" value="Confirm Password" />
<TextInput id="password_confirmation" type="password" class="mt-1 block w-full" v-model="form.password_confirmation" required autocomplete="new-password" />
<InputError class="mt-2" :message="form.errors.password_confirmation" />
</div>


<div class="pt-2">
<PrimaryButton :class="{ 'opacity-60': form.processing }" :disabled="form.processing" class="w-full">Create account</PrimaryButton>
</div>


<p class="text-center text-sm text-slate-500">Already registered? <Link :href="route('login')" class="text-indigo-600 hover:underline">Log in</Link></p>
</form>
</GuestLayout>
</template>