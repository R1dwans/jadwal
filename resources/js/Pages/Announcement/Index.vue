<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const announcements = ref([]);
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
    title: '',
    content: '',
    is_active: true,
});

const itemToDelete = ref(null);

const fetchAnnouncements = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/announcements');
        announcements.value = response.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    form.value = { id: null, title: '', content: '', is_active: true };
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
    form.value = { id: null, title: '', content: '', is_active: true };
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
            await axios.put(`/api/announcements/${form.value.id}`, form.value);
        } else {
            await axios.post('/api/announcements', form.value);
        }
        await fetchAnnouncements();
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
        await axios.delete(`/api/announcements/${itemToDelete.value.id}`);
        await fetchAnnouncements();
        closeDeleteModal();
    } catch (error) {
        console.error("Error deleting:", error);
    } finally {
        processing.value = false;
    }
};

const toggleActive = async (item) => {
    try {
        await axios.put(`/api/announcements/${item.id}`, {
            ...item,
            is_active: !item.is_active,
        });
        await fetchAnnouncements();
    } catch (error) {
        console.error("Error toggling:", error);
    }
};

onMounted(() => {
    fetchAnnouncements();
});
</script>

<template>
    <Head title="Pengumuman" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Pengumuman
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="text-lg font-bold">Daftar Pengumuman</h3>
                            <button @click="openCreateModal" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                + Tambah Pengumuman
                            </button>
                        </div>

                        <div v-if="loading" class="text-center py-8">Loading...</div>

                        <div v-else-if="announcements.length === 0" class="text-center py-8 text-gray-500">
                            Belum ada pengumuman
                        </div>

                        <div v-else class="space-y-4">
                            <div v-for="announcement in announcements" :key="announcement.id" 
                                 class="p-5 rounded-xl border transition-all"
                                 :class="announcement.is_active ? 'bg-amber-50 border-amber-200 dark:bg-amber-900/30 dark:border-amber-800' : 'bg-gray-50 border-gray-200 dark:bg-gray-700 dark:border-gray-600 opacity-60'">
                                <div class="flex justify-between items-start">
                                    <div class="flex-1">
                                        <div class="flex items-center gap-3 mb-2">
                                            <h4 class="text-lg font-bold" :class="announcement.is_active ? 'text-amber-800 dark:text-amber-300' : 'text-gray-600 dark:text-gray-400'">
                                                {{ announcement.title }}
                                            </h4>
                                            <span v-if="announcement.is_active" class="px-2 py-0.5 rounded-full bg-green-100 text-green-800 text-xs font-medium">
                                                Aktif
                                            </span>
                                            <span v-else class="px-2 py-0.5 rounded-full bg-gray-200 text-gray-600 text-xs font-medium">
                                                Nonaktif
                                            </span>
                                        </div>
                                        <p class="text-gray-600 dark:text-gray-400">{{ announcement.content }}</p>
                                        <p class="text-xs text-gray-400 mt-2">
                                            Dibuat: {{ new Date(announcement.created_at).toLocaleDateString('id-ID', { dateStyle: 'long' }) }}
                                        </p>
                                    </div>
                                    <div class="flex gap-2 ml-4">
                                        <button @click="toggleActive(announcement)" 
                                                class="px-3 py-1.5 rounded text-sm font-medium transition"
                                                :class="announcement.is_active ? 'bg-gray-200 text-gray-700 hover:bg-gray-300' : 'bg-green-100 text-green-700 hover:bg-green-200'">
                                            {{ announcement.is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                        <button @click="openEditModal(announcement)" class="px-3 py-1.5 bg-indigo-100 text-indigo-700 rounded text-sm font-medium hover:bg-indigo-200">
                                            Edit
                                        </button>
                                        <button @click="openDeleteModal(announcement)" class="px-3 py-1.5 bg-red-100 text-red-700 rounded text-sm font-medium hover:bg-red-200">
                                            Hapus
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" :title="isEditing ? 'Edit Pengumuman' : 'Tambah Pengumuman'">
            <form @submit.prevent="saveItem">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Judul</label>
                        <input v-model="form.title" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Judul pengumuman" />
                        <p v-if="errors.title" class="text-red-500 text-sm mt-1">{{ errors.title[0] }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Isi Pengumuman</label>
                        <textarea v-model="form.content" rows="4" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="Isi pengumuman..."></textarea>
                        <p v-if="errors.content" class="text-red-500 text-sm mt-1">{{ errors.content[0] }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <input v-model="form.is_active" type="checkbox" id="is_active" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" />
                        <label for="is_active" class="text-sm text-gray-700 dark:text-gray-300">Tampilkan di Display</label>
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
                Apakah Anda yakin ingin menghapus pengumuman <strong>{{ itemToDelete?.title }}</strong>?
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
