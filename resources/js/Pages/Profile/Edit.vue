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
        <template #header>
            <h2
                class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200"
            >
                Profile
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl space-y-6 sm:px-6 lg:px-8">
                <!-- Profile Information Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-gray-800 border-l-4 border-indigo-500">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <UpdateProfileInformationForm
                            :must-verify-email="mustVerifyEmail"
                            :status="status"
                            class="max-w-xl"
                        />
                    </div>
                </div>

                <!-- Password Update Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-gray-800 border-l-4 border-violet-500">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <UpdatePasswordForm class="max-w-xl" />
                    </div>
                </div>

                <!-- Delete User Card -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg dark:bg-gray-800 border-l-4 border-red-500">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <DeleteUserForm class="max-w-xl" />
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
