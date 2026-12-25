<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileInformationForm from './Partials/UpdateProfileInformationForm.vue';
import { Head } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});
</script>

<template>
    <Head title="Profile" />

    <AuthenticatedLayout>
        <div class="page-shell">
            <header class="page-heading"><h1 class="page-title">Profile</h1></header>
            <div class="grid items-start gap-4 lg:grid-cols-2">
                <div class="surface-card border-t-4 border-t-violet-200">
                    <UpdateProfileInformationForm :must-verify-email="mustVerifyEmail" :status="status" />
                </div>
                <div class="surface-card border-t-4 border-t-indigo-200">
                    <UpdatePasswordForm />
                </div>
                <details class="surface-card lg:col-span-2">
                    <summary class="cursor-pointer py-2 font-medium text-rose-900">Account deletion</summary>
                    <DeleteUserForm class="mt-3 max-w-prose" />
                </details>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
