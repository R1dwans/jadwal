<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const roles = ref([]);
const availablePermissions = ref([]);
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
    permissions: [],
});

const itemToDelete = ref(null);

const fetchRoles = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/roles');
        roles.value = response.data;
    } catch (error) {
        console.error("Error fetching roles:", error);
    } finally {
        loading.value = false;
    }
};

const fetchPermissions = async () => {
    try {
        const response = await axios.get('/api/permissions');
        availablePermissions.value = response.data;
    } catch (error) {
        console.error("Error fetching permissions:", error);
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    form.value = { id: null, name: '', permissions: [] };
    errors.value = {};
    showModal.value = true;
};

const openEditModal = (item) => {
    isEditing.value = true;
    form.value = { id: item.id, name: item.name, permissions: item.permissions || [] };
    errors.value = {};
    showModal.value = true;
};

const openDeleteModal = (item) => {
    itemToDelete.value = item;
    showDeleteModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    errors.value = {};
};

const closeDeleteModal = () => {
    showDeleteModal.value = false;
    itemToDelete.value = null;
};

const saveItem = async () => {
    processing.value = true;
    errors.value = {};

    try {
        if (isEditing.value) {
            await axios.put(`/api/roles/${form.value.id}`, form.value);
        } else {
            await axios.post('/api/roles', form.value);
        }
        await fetchRoles();
        closeModal();
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors;
        } else {
            console.error("Error saving:", error);
        }
    } finally {
        processing.value = false;
    }
};

const deleteItem = async () => {
    processing.value = true;
    try {
        await axios.delete(`/api/roles/${itemToDelete.value.id}`);
        await fetchRoles();
        closeDeleteModal();
    } catch (error) {
        if (error.response?.status === 403) {
            alert(error.response.data.message);
        }
        console.error("Error deleting:", error);
    } finally {
        processing.value = false;
    }
};

const getRoleBadgeClass = (role) => {
    const classes = {
        admin: 'bg-gradient-to-r from-red-500 to-pink-500',
        prodi: 'bg-gradient-to-r from-blue-500 to-cyan-500',
        dosen: 'bg-gradient-to-r from-green-500 to-emerald-500',
    };
    return classes[role] || 'bg-gradient-to-r from-gray-500 to-slate-500';
};

onMounted(() => {
    fetchRoles();
    fetchPermissions();
});
</script>

<template>
    <Head title="Manajemen Role" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Manajemen Role
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-6">
                            <h3 class="text-lg font-bold">Daftar Role</h3>
                            <button @click="openCreateModal" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                + Tambah Role
                            </button>
                        </div>

                        <div v-if="loading" class="text-center py-8">Loading...</div>

                        <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <div v-for="role in roles" :key="role.id" class="p-5 rounded-xl border border-gray-200 dark:border-gray-700 bg-gray-50 dark:bg-gray-700">
                                <div class="flex items-center justify-between mb-3">
                                    <span :class="getRoleBadgeClass(role.name)" class="px-4 py-1.5 rounded-full text-white text-sm font-bold uppercase">
                                        {{ role.name }}
                                    </span>
                                    <div class="flex gap-2">
                                        <button @click="openEditModal(role)" class="text-indigo-600 hover:text-indigo-900 text-sm">Edit</button>
                                        <button v-if="role.name !== 'admin'" @click="openDeleteModal(role)" class="text-red-600 hover:text-red-900 text-sm">Delete</button>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-500 dark:text-gray-400">
                                    <span class="font-medium text-gray-700 dark:text-gray-300">{{ role.users_count }}</span> user
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" :title="isEditing ? 'Edit Role' : 'Tambah Role'" max-width="lg">
            <form @submit.prevent="saveItem">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Role</label>
                    <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="admin, prodi, dosen" />
                    <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</p>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Assign Permissions</label>
                    <div v-if="availablePermissions.length === 0" class="text-sm text-gray-500">Loading permissions...</div>
                    <div v-else class="grid grid-cols-2 gap-2 max-h-60 overflow-y-auto p-2 border border-gray-200 dark:border-gray-700 rounded-md">
                        <label v-for="permission in availablePermissions" :key="permission" class="flex items-center space-x-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 p-1 rounded">
                            <input type="checkbox" :value="permission" v-model="form.permissions" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            <span>{{ permission }}</span>
                        </label>
                    </div>
                </div>
            </form>
            <template #footer>
                <button @click="closeModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                <button @click="saveItem" :disabled="processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50">
                    {{ processing ? 'Menyimpan...' : 'Simpan' }}
                </button>
            </template>
        </Modal>

        <!-- Delete Modal -->
        <Modal :show="showDeleteModal" @close="closeDeleteModal" title="Hapus Role" max-width="md">
            <p class="text-gray-600">Apakah Anda yakin ingin menghapus role <strong>{{ itemToDelete?.name }}</strong>?</p>
            <template #footer>
                <button @click="closeDeleteModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                <button @click="deleteItem" :disabled="processing" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 disabled:opacity-50">Hapus</button>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>
