<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';


defineProps({
canResetPassword: { type: Boolean },
status: { type: String },
});


const form = useForm({ email: '', password: '', remember: false });
const submit = () => {
form.post(route('login'), { onFinish: () => form.reset('password') });
};
</script>


<template>
<GuestLayout>
<Head title="Log in" />


<div class="mb-6 text-center">
<h2 class="text-2xl font-semibold text-slate-800">Welcome back</h2>
<p class="text-sm text-slate-500 mt-1">Ready to take on the day?</p>
</div>


<div v-if="status" class="mb-4 text-sm font-medium text-green-600">{{ status }}</div>


<form @submit.prevent="submit" class="space-y-4">
<div>
<InputLabel for="email" value="Email" />
<TextInput id="email" type="email" class="mt-1 block w-full" v-model="form.email" required autofocus autocomplete="username" />
<InputError class="mt-2" :message="form.errors.email" />
</div>


<div>
<InputLabel for="password" value="Password" />
<TextInput id="password" type="password" class="mt-1 block w-full" v-model="form.password" required autocomplete="current-password" />
<InputError class="mt-2" :message="form.errors.password" />
</div>


<div class="flex items-center justify-between">
<label class="flex items-center gap-2 text-sm text-slate-600">
<Checkbox name="remember" v-model:checked="form.remember" />
Remember me
</label>


<div>
<Link v-if="canResetPassword" :href="route('password.request')" class="text-sm text-indigo-600 hover:underline">Forgot your password?</Link>
</div>
</div>


<div class="pt-2">
<PrimaryButton :class="{ 'opacity-60': form.processing }" :disabled="form.processing" class="w-full">
Log in
</PrimaryButton>
</div>


<p class="text-center text-sm text-slate-500">
Don't have an account?
<Link :href="route('register')" class="text-indigo-600 hover:underline">Create one</Link>
</p>
</form>
</GuestLayout>
</template>
