<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

const permissions = ref([]);
const roles = ref([]);
const loading = ref(true);

// Modal State
const showModal = ref(false);
const showDeleteModal = ref(false);
const isEditing = ref(false);
const processing = ref(false);
const errors = ref({});

// Form Data
const form = ref({
    id: null,
    name: '',
});

const itemToDelete = ref(null);

const permissionGroups = computed(() => {
    const groups = {};
    permissions.value.forEach(p => {
        const parts = p.name.split('_');
        const action = parts[0]; // view, create, edit, delete
        const module = parts.slice(1).join('_'); // prodi, dosen, etc
        
        if (!groups[module]) {
            groups[module] = [];
        }
        groups[module].push({ name: p.name, action });
    });
    return groups;
});

const fetchPermissions = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/permissions');
        permissions.value = response.data.map(name => ({ name }));
    } catch (error) {
        console.error("Error fetching permissions:", error);
    } finally {
        loading.value = false;
    }
};

const fetchRoles = async () => {
    try {
        const response = await axios.get('/api/roles');
        roles.value = response.data;
    } catch (error) {
        console.error("Error fetching roles:", error);
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    form.value = { id: null, name: '' };
    errors.value = {};
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    errors.value = {};
};

const saveItem = async () => {
    processing.value = true;
    errors.value = {};

    try {
        await axios.post('/api/permissions', { name: form.value.name });
        await fetchPermissions();
        closeModal();
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors;
        }
        console.error("Error saving:", error);
    } finally {
        processing.value = false;
    }
};

const getActionColor = (action) => {
    const colors = {
        view: 'bg-blue-100 text-blue-700',
        create: 'bg-green-100 text-green-700',
        edit: 'bg-yellow-100 text-yellow-700',
        delete: 'bg-red-100 text-red-700',
        cancel: 'bg-orange-100 text-orange-700',
        reschedule: 'bg-purple-100 text-purple-700',
    };
    return colors[action] || 'bg-gray-100 text-gray-700';
};

const formatModuleName = (name) => {
    return name.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
};

onMounted(() => {
    fetchPermissions();
    fetchRoles();
});
</script>

<template>
    <Head title="Manajemen Permission" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Manajemen Permission
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-indigo-100 dark:bg-indigo-900">
                                <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Total Permission</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ permissions.length }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-purple-100 dark:bg-purple-900">
                                <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Total Role</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ roles.length }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-xl p-6 shadow-sm border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center gap-4">
                            <div class="p-3 rounded-xl bg-green-100 dark:bg-green-900">
                                <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">Modul</p>
                                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ Object.keys(permissionGroups).length }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Permissions by Module -->
                <div class="bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold">Permission Per Modul</h3>
                            <button @click="openCreateModal" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                + Tambah Permission
                            </button>
                        </div>

                        <div v-if="loading" class="text-center py-8">Loading...</div>

                        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div v-for="(perms, module) in permissionGroups" :key="module" 
                                 class="p-5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                <h4 class="font-bold text-gray-900 dark:text-white mb-3 capitalize">
                                    {{ formatModuleName(module) }}
                                </h4>
                                <div class="flex flex-wrap gap-2">
                                    <span v-for="perm in perms" :key="perm.name" 
                                          :class="getActionColor(perm.action)"
                                          class="px-2 py-1 rounded text-xs font-medium capitalize">
                                        {{ perm.action }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Role Permission Matrix -->
                        <div class="mt-8">
                            <h3 class="text-lg font-bold mb-4">Role Permission Matrix</h3>
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                    <thead class="bg-gray-50 dark:bg-gray-700">
                                        <tr>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Role</th>
                                            <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">Permissions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                                        <tr v-for="role in roles" :key="role.id">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <span class="px-3 py-1 rounded-full text-sm font-bold text-white"
                                                      :class="role.name === 'admin' ? 'bg-red-500' : role.name === 'prodi' ? 'bg-blue-500' : 'bg-green-500'">
                                                    {{ role.name }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="flex flex-wrap gap-1">
                                                    <span v-for="perm in role.permissions" :key="perm" 
                                                          class="px-2 py-0.5 rounded bg-gray-100 dark:bg-gray-600 text-xs text-gray-700 dark:text-gray-300">
                                                        {{ perm }}
                                                    </span>
                                                    <span v-if="role.permissions?.length === 0" class="text-gray-400 text-sm">No permissions</span>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create Modal -->
        <Modal :show="showModal" @close="closeModal" title="Tambah Permission" max-width="md">
            <form @submit.prevent="saveItem">
                <div>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Permission</label>
                    <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="view_module, create_module, etc" />
                    <p class="text-xs text-gray-500 mt-1">Format: action_module (contoh: view_jadwal, create_prodi)</p>
                    <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</p>
                </div>
            </form>
            <template #footer>
                <button @click="closeModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                <button @click="saveItem" :disabled="processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50">
                    {{ processing ? 'Menyimpan...' : 'Simpan' }}
                </button>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>
