<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Modal from '@/Components/Modal.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted, watch, computed } from 'vue';
import axios from 'axios';

const jadwals = ref([]);
const academicYears = ref([]);
const programStudis = ref([]);
const matakuliahs = ref([]);
const dosens = ref([]);
const ruangans = ref([]);
const selectedAcademicYearId = ref(null);
const selectedProdiId = ref('');
const selectedProdiIdInModal = ref('');
const loading = ref(true);

// Modal State
const showModal = ref(false);
const showDeleteModal = ref(false);
const showCancelModal = ref(false);
const showRescheduleModal = ref(false);
const isEditing = ref(false);
const processing = ref(false);
const errors = ref({});
const conflictError = ref('');

const dayLabels = {
    mon: 'Senin', tue: 'Selasa', wed: 'Rabu', thu: 'Kamis', fri: 'Jumat', sat: 'Sabtu', sun: 'Minggu'
};

const statusLabels = {
    active: { label: 'Aktif', class: 'bg-green-100 text-green-800' },
    cancelled: { label: 'Dibatalkan', class: 'bg-red-100 text-red-800' },
    rescheduled: { label: 'Dijadwal Ulang', class: 'bg-yellow-100 text-yellow-800' },
};

const filteredMatakuliahs = computed(() => {
    if (!selectedProdiIdInModal.value) return matakuliahs.value;
    return matakuliahs.value.filter(mk => mk.prodi_id == selectedProdiIdInModal.value);
});

// Form Data
const form = ref({
    id: null,
    academic_year_id: '',
    matakuliah_id: '',
    dosen_id: '',
    ruangan_id: '',
    day: 'mon',
    schedule_date: new Date().toISOString().split('T')[0],
    start_time: '07:30',
    end_time: '09:10',
    class_code: '',
});

const cancelForm = ref({ id: null, cancel_reason: '' });
const rescheduleForm = ref({ id: null, schedule_date: '', start_time: '', end_time: '', ruangan_id: '' });

const itemToDelete = ref(null);
const itemToCancel = ref(null);
const itemToReschedule = ref(null);

const fetchAcademicYears = async () => {
    try {
        const response = await axios.get('/api/academic-years');
        academicYears.value = response.data;
        const activeYear = response.data.find(y => y.is_active);
        if (activeYear && !selectedAcademicYearId.value) {
            selectedAcademicYearId.value = activeYear.id;
        }
    } catch (error) {
        console.error("Error fetching academic years:", error);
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

const fetchMasterData = async () => {
    try {
        const [mkRes, dosenRes, ruanganRes] = await Promise.all([
            axios.get('/api/matakuliahs'),
            axios.get('/api/dosens'),
            axios.get('/api/ruangans'),
        ]);
        matakuliahs.value = mkRes.data;
        dosens.value = dosenRes.data;
        ruangans.value = ruanganRes.data;
    } catch (error) {
        console.error("Error fetching master data:", error);
    }
};

const fetchJadwals = async () => {
    if (!selectedAcademicYearId.value) return;
    loading.value = true;
    try {
        const response = await axios.get('/api/jadwals', {
            params: {
                academic_year_id: selectedAcademicYearId.value,
                prodi_id: selectedProdiId.value || undefined
            }
        });
        jadwals.value = response.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const openCreateModal = () => {
    isEditing.value = false;
    const today = new Date().toISOString().split('T')[0];
    form.value = {
        id: null,
        academic_year_id: selectedAcademicYearId.value || '',
        matakuliah_id: '',
        dosen_id: '',
        ruangan_id: '',
        day: 'mon',
        schedule_date: today,
        start_time: '07:30',
        end_time: '09:10',
        class_code: '',
    };
    errors.value = {};
    conflictError.value = '';
    selectedProdiIdInModal.value = selectedProdiId.value || '';
    showModal.value = true;
};

const openEditModal = (item) => {
    isEditing.value = true;
    form.value = {
        ...item,
        start_time: item.start_time?.substring(0, 5) || '07:30',
        end_time: item.end_time?.substring(0, 5) || '09:10',
    };
    errors.value = {};
    conflictError.value = '';
    selectedProdiIdInModal.value = item.matakuliah?.prodi_id || '';
    showModal.value = true;
};

const openDeleteModal = (item) => {
    itemToDelete.value = item;
    showDeleteModal.value = true;
};

const openCancelModal = (item) => {
    itemToCancel.value = item;
    cancelForm.value = { id: item.id, cancel_reason: '' };
    errors.value = {};
    showCancelModal.value = true;
};

const openRescheduleModal = (item) => {
    itemToReschedule.value = item;
    rescheduleForm.value = {
        id: item.id,
        schedule_date: item.schedule_date || '',
        start_time: item.start_time?.substring(0, 5) || '07:30',
        end_time: item.end_time?.substring(0, 5) || '09:10',
        ruangan_id: item.ruangan_id,
    };
    errors.value = {};
    conflictError.value = '';
    showRescheduleModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    errors.value = {};
    conflictError.value = '';
};

const closeDeleteModal = () => {
    showDeleteModal.value = false;
    itemToDelete.value = null;
};

const closeCancelModal = () => {
    showCancelModal.value = false;
    itemToCancel.value = null;
    cancelForm.value = { id: null, cancel_reason: '' };
};

const closeRescheduleModal = () => {
    showRescheduleModal.value = false;
    itemToReschedule.value = null;
    conflictError.value = '';
};

const saveItem = async () => {
    processing.value = true;
    errors.value = {};
    conflictError.value = '';

    try {
        if (isEditing.value) {
            await axios.put(`/api/jadwals/${form.value.id}`, form.value);
        } else {
            await axios.post('/api/jadwals', form.value);
        }
        await fetchJadwals();
        closeModal();
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {};
            if (error.response.data.message) {
                conflictError.value = error.response.data.message;
            }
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
        await axios.delete(`/api/jadwals/${itemToDelete.value.id}`);
        await fetchJadwals();
        closeDeleteModal();
    } catch (error) {
        console.error("Error deleting:", error);
    } finally {
        processing.value = false;
    }
};

const cancelItem = async () => {
    processing.value = true;
    errors.value = {};
    try {
        await axios.post(`/api/jadwals/${cancelForm.value.id}/cancel`, {
            cancel_reason: cancelForm.value.cancel_reason,
        });
        await fetchJadwals();
        closeCancelModal();
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {};
        }
        console.error("Error cancelling:", error);
    } finally {
        processing.value = false;
    }
};

const rescheduleItem = async () => {
    processing.value = true;
    errors.value = {};
    conflictError.value = '';
    try {
        await axios.post(`/api/jadwals/${rescheduleForm.value.id}/reschedule`, {
            schedule_date: rescheduleForm.value.schedule_date,
            start_time: rescheduleForm.value.start_time,
            end_time: rescheduleForm.value.end_time,
            ruangan_id: rescheduleForm.value.ruangan_id,
        });
        await fetchJadwals();
        closeRescheduleModal();
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {};
            if (error.response.data.message) {
                conflictError.value = error.response.data.message;
            }
        }
        console.error("Error rescheduling:", error);
    } finally {
        processing.value = false;
    }
};

onMounted(async () => {
    await Promise.all([
        fetchAcademicYears(),
        fetchProgramStudis(),
        fetchMasterData()
    ]);
    fetchJadwals();
});

watch([selectedAcademicYearId, selectedProdiId], () => {
    fetchJadwals();
});
</script>

<template>
    <Head title="Jadwal Kuliah" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Jadwal Kuliah
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg dark:bg-gray-800">
                    <div class="p-6 text-gray-900 dark:text-gray-100">
                        <div class="flex justify-between items-center mb-4 flex-wrap gap-4">
                            <div class="flex items-center gap-4 flex-wrap">
                                <div class="flex items-center gap-2">
                                    <label for="academicYear" class="text-sm font-medium">Tahun Akademik:</label>
                                    <select 
                                        id="academicYear" 
                                        v-model="selectedAcademicYearId"
                                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 text-sm"
                                    >
                                        <option v-for="year in academicYears" :key="year.id" :value="year.id">
                                            {{ year.name }} ({{ year.semester === 'odd' ? 'Ganjil' : 'Genap' }})
                                        </option>
                                    </select>
                                </div>
                                <div class="flex items-center gap-2">
                                    <label for="prodiFilter" class="text-sm font-medium">Program Studi:</label>
                                    <select 
                                        id="prodiFilter" 
                                        v-model="selectedProdiId"
                                        class="rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 text-sm"
                                    >
                                        <option value="">Semua Prodi</option>
                                        <option v-for="prodi in programStudis" :key="prodi.id" :value="prodi.id">
                                            {{ prodi.name }}
                                        </option>
                                    </select>
                                </div>
                            </div>
                            <button @click="openCreateModal" class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 transition">
                                + Tambah Jadwal
                            </button>
                        </div>

                        <div v-if="loading" class="text-center py-8">Loading...</div>

                        <div v-else-if="jadwals.length === 0" class="text-center py-8 text-gray-500">
                            Belum ada jadwal untuk tahun akademik ini.
                        </div>

                        <div v-else class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                                <thead class="bg-gray-50 dark:bg-gray-700">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Tanggal</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Waktu</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Program Studi</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Matakuliah</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Dosen</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Ruangan</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Status</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-300">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-800 dark:divide-gray-700">
                                    <tr v-for="jadwal in jadwals" :key="jadwal.id" :class="{ 'opacity-50': jadwal.status === 'cancelled' }">
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="px-2 py-1 rounded bg-indigo-100 text-indigo-800 text-xs font-medium dark:bg-indigo-900 dark:text-indigo-200">
                                                {{ jadwal.schedule_date }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap font-mono text-sm">
                                            {{ jadwal.start_time?.substring(0,5) }} - {{ jadwal.end_time?.substring(0,5) }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-gray-600 dark:text-gray-400">
                                            {{ jadwal.matakuliah?.program_studi?.name || '-' }}
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap font-medium">{{ jadwal.matakuliah?.name || '-' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap text-gray-600 dark:text-gray-400">{{ jadwal.dosen?.name || '-' }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span class="px-2 py-1 rounded bg-purple-100 text-purple-800 text-xs font-medium dark:bg-purple-900 dark:text-purple-200">
                                                {{ jadwal.ruangan?.name || '-' }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap">
                                            <span :class="statusLabels[jadwal.status || 'active'].class" class="px-2 py-1 rounded text-xs font-medium">
                                                {{ statusLabels[jadwal.status || 'active'].label }}
                                            </span>
                                            <p v-if="jadwal.cancel_reason" class="text-xs text-gray-500 mt-1">{{ jadwal.cancel_reason }}</p>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                            <template v-if="jadwal.status === 'active'">
                                                <button @click="openEditModal(jadwal)" class="text-indigo-600 hover:text-indigo-900">Edit</button>
                                                <button @click="openRescheduleModal(jadwal)" class="text-yellow-600 hover:text-yellow-900">Reschedule</button>
                                                <button @click="openCancelModal(jadwal)" class="text-orange-600 hover:text-orange-900">Cancel</button>
                                            </template>
                                            <button @click="openDeleteModal(jadwal)" class="text-red-600 hover:text-red-900">Delete</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <Modal :show="showModal" @close="closeModal" :title="isEditing ? 'Edit Jadwal' : 'Tambah Jadwal'">
            <form @submit.prevent="saveItem">
                <div v-if="conflictError" class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
                    <p class="font-medium">⚠️ Konflik Jadwal!</p>
                    <p class="text-sm">{{ conflictError }}</p>
                </div>
                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Tanggal</label>
                            <input v-model="form.schedule_date" type="date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                            <p v-if="errors.schedule_date" class="text-red-500 text-sm mt-1">{{ errors.schedule_date[0] }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kode Kelas</label>
                            <input v-model="form.class_code" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" placeholder="TI-1A" />
                            <p v-if="errors.class_code" class="text-red-500 text-sm mt-1">{{ errors.class_code[0] }}</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jam Mulai</label>
                            <input v-model="form.start_time" type="time" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jam Selesai</label>
                            <input v-model="form.end_time" type="time" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Program Studi</label>
                        <select v-model="selectedProdiIdInModal" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Semua Program Studi</option>
                            <option v-for="prodi in programStudis" :key="prodi.id" :value="prodi.id">{{ prodi.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Matakuliah</label>
                        <select v-model="form.matakuliah_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Pilih Matakuliah</option>
                            <option v-for="mk in filteredMatakuliahs" :key="mk.id" :value="mk.id">{{ mk.code }} - {{ mk.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Dosen</label>
                        <select v-model="form.dosen_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Pilih Dosen</option>
                            <option v-for="dosen in dosens" :key="dosen.id" :value="dosen.id">{{ dosen.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Ruangan</label>
                        <select v-model="form.ruangan_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">Pilih Ruangan</option>
                            <option v-for="ruangan in ruangans" :key="ruangan.id" :value="ruangan.id">{{ ruangan.code }} - {{ ruangan.name }}</option>
                        </select>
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
        <Modal :show="showDeleteModal" @close="closeDeleteModal" title="Hapus Jadwal" max-width="md">
            <p class="text-gray-600">Apakah Anda yakin ingin menghapus jadwal <strong>{{ itemToDelete?.matakuliah?.name }}</strong>?</p>
            <template #footer>
                <button @click="closeDeleteModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                <button @click="deleteItem" :disabled="processing" class="px-4 py-2 bg-red-600 text-white rounded-md hover:bg-red-700 disabled:opacity-50">Hapus</button>
            </template>
        </Modal>

        <!-- Cancel Modal -->
        <Modal :show="showCancelModal" @close="closeCancelModal" title="Batalkan Jadwal" max-width="md">
            <div class="space-y-4">
                <p class="text-gray-600">Batalkan jadwal <strong>{{ itemToCancel?.matakuliah?.name }}</strong> pada {{ itemToCancel?.schedule_date }}?</p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Alasan Pembatalan</label>
                    <input v-model="cancelForm.cancel_reason" type="text" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" placeholder="Misal: Dosen berhalangan" />
                    <p v-if="errors.cancel_reason" class="text-red-500 text-sm mt-1">{{ errors.cancel_reason[0] }}</p>
                </div>
            </div>
            <template #footer>
                <button @click="closeCancelModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                <button @click="cancelItem" :disabled="processing" class="px-4 py-2 bg-orange-600 text-white rounded-md hover:bg-orange-700 disabled:opacity-50">Konfirmasi Cancel</button>
            </template>
        </Modal>

        <!-- Reschedule Modal -->
        <Modal :show="showRescheduleModal" @close="closeRescheduleModal" title="Jadwal Ulang" max-width="lg">
            <div v-if="conflictError" class="mb-4 p-4 bg-red-50 border border-red-200 rounded-lg text-red-700">
                <p class="font-medium">⚠️ Konflik Jadwal!</p>
                <p class="text-sm">{{ conflictError }}</p>
            </div>
            <div class="space-y-4">
                <p class="text-gray-600 mb-4">Jadwal ulang <strong>{{ itemToReschedule?.matakuliah?.name }}</strong></p>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Baru</label>
                    <input v-model="rescheduleForm.schedule_date" type="date" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Mulai</label>
                        <input v-model="rescheduleForm.start_time" type="time" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Jam Selesai</label>
                        <input v-model="rescheduleForm.end_time" type="time" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ruangan</label>
                    <select v-model="rescheduleForm.ruangan_id" class="w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        <option v-for="ruangan in ruangans" :key="ruangan.id" :value="ruangan.id">{{ ruangan.code }} - {{ ruangan.name }}</option>
                    </select>
                </div>
            </div>
            <template #footer>
                <button @click="closeRescheduleModal" class="px-4 py-2 bg-gray-200 text-gray-800 rounded-md hover:bg-gray-300">Batal</button>
                <button @click="rescheduleItem" :disabled="processing" class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 disabled:opacity-50">Jadwal Ulang</button>
            </template>
        </Modal>
    </AuthenticatedLayout>
</template>
