<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import Toast from '@/Components/Toast.vue';
import ImportModal from './ImportModal.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const matakuliahs = ref([]);
const programStudis = ref([]);
const loading = ref(false);

// Modal State
const showModal = ref(false);
const showDeleteModal = ref(false);
const showImportModal = ref(false);
const isEditing = ref(false);
const processing = ref(false);
const errors = ref({});

// Toast State
const showToast = ref(false);
const toastMessage = ref('');
const toastType = ref('success');

const displayToast = (message, type = 'success') => {
    toastMessage.value = message;
    toastType.value = type;
    showToast.value = true;
};

// Form Data
const form = ref({
    id: null,
    code: '',
    name: '',
    sks: '',
    semester: '',
    prodi_id: '',
    type: 'theory',
});

const itemToDelete = ref(null);

const fetchMatakuliahs = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/matakuliahs');
        matakuliahs.value = response.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const fetchProgramStudis = async () => {
    try {
        const response = await axios.get('/api/program-studis');
        programStudis.value = response.data;
    } catch (error) {
        console.error("Error fetching program studis:", error);
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    form.value = { id: null, code: '', name: '', sks: '', semester: '', prodi_id: '', type: 'theory' };
    errors.value = {};
    showModal.value = true;
};

const openEditModal = (item) => {
    isEditing.value = true;
    form.value = { ...item, prodi_id: item.program_studi?.id }; // Ensure prodi_id is mapped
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
    form.value = { id: null, code: '', name: '', sks: '', semester: '', prodi_id: '', type: 'theory' };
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
            await axios.put(`/api/matakuliahs/${form.value.id}`, form.value);
            displayToast('Matakuliah berhasil diperbarui.');
        } else {
            await axios.post('/api/matakuliahs', form.value);
            displayToast('Matakuliah berhasil ditambahkan.');
        }
        await fetchMatakuliahs();
        closeModal();
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors;
            displayToast('Harap periksa kembali inputan anda.', 'error');
        } else {
            console.error("Error saving:", error);
            displayToast('Terjadi kesalahan saat menyimpan data.', 'error');
        }
    } finally {
        processing.value = false;
    }
};

const deleteItem = async () => {
    processing.value = true;
    try {
        await axios.delete(`/api/matakuliahs/${itemToDelete.value.id}`);
        await fetchMatakuliahs();
        closeDeleteModal();
        displayToast('Matakuliah berhasil dihapus.');
    } catch (error) {
        console.error("Error deleting:", error);
         if (error.response && error.response.data && error.response.data.message) {
             displayToast(error.response.data.message, 'error');
        } else {
             displayToast('Gagal menghapus matakuliah.', 'error');
        }
        closeDeleteModal(); 
    } finally {
        processing.value = false;
    }
};

onMounted(() => {
    fetchMatakuliahs();
    fetchProgramStudis();
});
</script>

<template>
    <Head title="Matakuliah" />

    <AuthenticatedLayout>
        
        <Toast :show="showToast" :message="toastMessage" :type="toastType" @close="showToast = false" />
        
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Matakuliah
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold">Data Matakuliah</h3>
                            <div class="space-x-2">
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
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Kode</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">SKS</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Semester</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Prodi</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Tipe</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                                <tr v-for="mk in matakuliahs" :key="mk.id">
                                    <td class="px-6 py-4 whitespace-nowrap font-mono">{{ mk.code }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ mk.name }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">{{ mk.sks }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">{{ mk.semester }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">{{ mk.program_studi?.name || '-' }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="mk.type === 'practicum' ? 'bg-orange-100 text-orange-800' : 'bg-green-100 text-green-800'" class="px-2 py-1 rounded-full text-xs font-medium">
                                            {{ mk.type === 'practicum' ? 'Praktikum' : 'Teori' }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                        <button @click="openEditModal(mk)" class="text-indigo-600 hover:text-indigo-900 mr-3">Edit</button>
                                        <button @click="openDeleteModal(mk)" class="text-red-600 hover:text-red-900">Delete</button>
                                    </td>
                                </tr>
                                <tr v-if="matakuliahs.length === 0">
                                    <td colspan="7" class="px-6 py-8 text-center text-gray-500">No data available</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" :title="isEditing ? 'Edit Matakuliah' : 'Tambah Matakuliah'">
            <form @submit.prevent="saveItem">
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode</label>
                            <input v-model="form.code" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="MK001" />
                            <p v-if="errors.code" class="text-red-500 text-sm mt-1">{{ errors.code[0] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Program Studi</label>
                            <select v-model="form.prodi_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="">Pilih Prodi</option>
                                <option v-for="prodi in programStudis" :key="prodi.id" :value="prodi.id">{{ prodi.name }}</option>
                            </select>
                            <p v-if="errors.prodi_id" class="text-red-500 text-sm mt-1">{{ errors.prodi_id[0] }}</p>
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Matakuliah</label>
                        <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Algoritma & Pemrograman" />
                        <p v-if="errors.name" class="text-red-500 text-sm mt-1">{{ errors.name[0] }}</p>
                    </div>
                    <div class="grid grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">SKS</label>
                            <input v-model="form.sks" type="number" min="1" max="6" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="3" />
                            <p v-if="errors.sks" class="text-red-500 text-sm mt-1">{{ errors.sks[0] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Semester</label>
                            <input v-model="form.semester" type="number" min="1" max="8" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="1" />
                            <p v-if="errors.semester" class="text-red-500 text-sm mt-1">{{ errors.semester[0] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tipe</label>
                            <select v-model="form.type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                <option value="theory">Teori</option>
                                <option value="practicum">Praktikum</option>
                            </select>
                            <p v-if="errors.type" class="text-red-500 text-sm mt-1">{{ errors.type[0] }}</p>
                        </div>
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
        <Modal :show="showDeleteModal" @close="closeDeleteModal" title="Hapus Matakuliah">
            <div class="p-6">
                <p class="text-gray-700 dark:text-gray-300">
                    Apakah Anda yakin ingin menghapus matakuliah <span class="font-bold">{{ itemToDelete?.name }}</span>? Data ini tidak dapat dikembalikan.
                </p>
                <div class="mt-6 flex justify-end gap-3">
                    <button @click="closeDeleteModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300 dark:bg-gray-600 dark:text-white dark:hover:bg-gray-500">Batal</button>
                    <button @click="deleteItem" :disabled="processing" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 disabled:opacity-50">
                        {{ processing ? 'Menghapus...' : 'Hapus' }}
                    </button>
                </div>
            </div>
        </Modal>
        
        <!-- Import Modal -->
        <ImportModal 
            :show="showImportModal" 
            :program-studis="programStudis"
            @close="showImportModal = false" 
            @success="fetchMatakuliahs" 
        />

    </AuthenticatedLayout>
</template>
