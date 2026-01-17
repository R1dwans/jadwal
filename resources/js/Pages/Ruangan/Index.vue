<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const ruangans = ref([]);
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
    code: '',
    name: '',
    capacity: '',
    type: 'theory',
});

const itemToDelete = ref(null);

const fetchRuangans = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/ruangans');
        ruangans.value = response.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    form.value = { id: null, code: '', name: '', capacity: '', type: 'theory' };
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

const closeModal = () => {
    showModal.value = false;
    form.value = { id: null, code: '', name: '', capacity: '', type: 'theory' };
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
            await axios.put(`/api/ruangans/${form.value.id}`, form.value);
        } else {
            await axios.post('/api/ruangans', form.value);
        }
        await fetchRuangans();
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
        await axios.delete(`/api/ruangans/${itemToDelete.value.id}`);
        await fetchRuangans();
        closeDeleteModal();
    } catch (error) {
        console.error("Error deleting:", error);
    } finally {
        processing.value = false;
    }
};

onMounted(() => {
    fetchRuangans();
});
</script>

<template>
    <Head title="Ruangan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Ruangan
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold">Data Ruangan</h3>
                            <button @click="openCreateModal" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                + Tambah Data
                            </button>
                        </div>

                        <div v-if="loading" class="text-center py-8">Loading...</div>

                        <table v-else class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                            <thead class="bg-gray-50 dark:bg-gray-700">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Kapasitas</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Tipe</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                                <tr v-for="ruangan in ruangans" :key="ruangan.id">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono">{{ ruangan.code }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ ruangan.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ ruangan.capacity }} orang</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="ruangan.type === 'lab' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800'" class="px-2 py-1 rounded-full text-xs font-medium">
                                            {{ ruangan.type === 'lab' ? 'Laboratorium' : 'Teori' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="openEditModal(ruangan)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                        <button @click="openDeleteModal(ruangan)" class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                </tr>
                                <tr v-if="ruangans.length === 0">
                                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">No data available</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" :title="isEditing ? 'Edit Ruangan' : 'Tambah Ruangan'">
            <form @submit.prevent="saveItem">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode</label>
                        <input v-model="form.code" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="LB01" />
                        <p v-if="errors.code" class="text-red-500 text-sm mt-1">{{ errors.code[0] }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama</label>
                        <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Lab Komputer 1" />
                        <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kapasitas</label>
                        <input v-model="form.capacity" type="number" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="30" />
                        <p v-if="errors.capacity" class="text-red-500 text-sm mt-1">{{ errors.capacity[0] }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tipe</label>
                        <select v-model="form.type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="theory">Teori</option>
                            <option value="lab">Laboratorium</option>
                        </select>
                        <p v-if="errors.type" class="text-red-500 text-sm mt-1">{{ errors.type[0] }}</p>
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
    </AuthenticatedLayout>
</template>
