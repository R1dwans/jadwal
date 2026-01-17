<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';
import ImportModal from './ImportModal.vue';

const dosens = ref([]);
const loading = ref(true);

// Modal State
const showModal = ref(false);
const showImportModal = ref(false);
const showDeleteModal = ref(false);
const isEditing = ref(false);
const processing = ref(false);
const errors = ref({});

// Form Data
const form = ref({
    id: null,
    nidn: '',
    name: '',
    email: '',
});

const itemToDelete = ref(null);

const fetchDosens = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/dosens');
        dosens.value = response.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    form.value = { id: null, nidn: '', name: '', email: '' };
    errors.value = {};
    showModal.value = true;
};

const openEditModal = (item) => {
    isEditing.value = true;
    form.value = { ...item };
    errors.value = {};
    showModal.value = true;
};

const openDeleteModal = (item) => {
    itemToDelete.value = item;
    showDeleteModal.value = true;
};

const openImportModal = () => {
    showImportModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    form.value = { id: null, nidn: '', name: '', email: '' };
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
            await axios.put(`/api/dosens/${form.value.id}`, form.value);
        } else {
            await axios.post('/api/dosens', form.value);
        }
        await fetchDosens();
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
        await axios.delete(`/api/dosens/${itemToDelete.value.id}`);
        await fetchDosens();
        closeDeleteModal();
    } catch (error) {
        console.error("Error deleting:", error);
    } finally {
        processing.value = false;
    }
};

onMounted(() => {
    fetchDosens();
});
</script>

<template>
    <Head title="Dosen" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Dosen
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold">Data Dosen</h3>
                            <div class="flex gap-2">
                                <button @click="openImportModal" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                                    Import Excel
                                </button>
                                <button @click="openCreateModal" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                    + Tambah Data
                                </button>
                            </div>
                        </div>

                        <div v-if="loading" class="text-center py-8">Loading...</div>

                        <table v-else class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">NIDN</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Email</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                                <tr v-for="dosen in dosens" :key="dosen.id">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono">{{ dosen.nidn }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ dosen.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-gray-500">{{ dosen.email || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="openEditModal(dosen)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                        <button @click="openDeleteModal(dosen)" class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                </tr>
                                <tr v-if="dosens.length === 0">
                                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">No data available</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" :title="isEditing ? 'Edit Dosen' : 'Tambah Dosen'">
            <form @submit.prevent="saveItem">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">NIDN</label>
                        <input v-model="form.nidn" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="0012345678" />
                        <p v-if="errors.nidn" class="text-red-500 text-sm mt-1">{{ errors.nidn[0] }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama</label>
                        <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Dr. Ahmad Fauzi, M.Kom" />
                        <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email (Opsional)</label>
                        <input v-model="form.email" type="email" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="dosen@email.com" />
                        <p v-if="errors.email" class="text-red-500 text-sm mt-1">{{ errors.email[0] }}</p>
                    </div>
                </div>
            </form>
            <template #footer>
                <button @click="closeModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 dark:bg-gray-600 dark:text-white dark:hover:bg-gray-500">Batal</button>
                <button @click="saveItem" :disabled="processing" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 disabled:opacity-50">
                    {{ processing ? 'Menyimpan...' : 'Simpan' }}
                </button>
            </template>
        </Modal>

        <!-- Delete Confirmation Modal -->
        <Modal :show="showDeleteModal" @close="closeDeleteModal" title="Konfirmasi Hapus" max-width="md">
            <p class="text-gray-600 dark:text-gray-300">
                Apakah Anda yakin ingin menghapus <strong>{{ itemToDelete?.name }}</strong>? Tindakan ini tidak dapat dibatalkan.
            </p>
            <template #footer>
                <button @click="closeDeleteModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 dark:bg-gray-600 dark:text-white dark:hover:bg-gray-500">Batal</button>
                <button @click="deleteItem" :disabled="processing" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 disabled:opacity-50">
                    {{ processing ? 'Menghapus...' : 'Hapus' }}
                </button>
            </template>
        </Modal>

        <!-- Import Modal -->
        <ImportModal :show="showImportModal" @close="showImportModal = false" @success="fetchDosens" />

    </AuthenticatedLayout>
</template>
