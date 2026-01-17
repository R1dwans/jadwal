<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const settings = ref({});
const loading = ref(true);
const saving = ref(false);
const saved = ref(false);
const uploadingLogo = ref(false);
const logoFile = ref(null);

const settingsSchema = [
    { 
        group: 'Informasi Aplikasi',
        icon: '🏛️',
        fields: [
            { key: 'app_name', label: 'Nama Aplikasi', type: 'text', placeholder: 'Jadwal Kuliah' },
            { key: 'faculty_name', label: 'Nama Fakultas', type: 'text', placeholder: 'Fakultas Ilmu Komputer' },
            { key: 'university_name', label: 'Nama Universitas', type: 'text', placeholder: 'Universitas XYZ' },
            { key: 'semester_current', label: 'Semester Aktif', type: 'text', placeholder: 'Ganjil 2025/2026' },
        ]
    },
    {
        group: 'Kontak',
        icon: '📞',
        fields: [
            { key: 'faculty_address', label: 'Alamat', type: 'textarea', placeholder: 'Jl. Pendidikan No. 123' },
            { key: 'faculty_phone', label: 'Telepon', type: 'text', placeholder: '(021) 123-4567' },
            { key: 'faculty_email', label: 'Email', type: 'email', placeholder: 'fakultas@university.ac.id' },
        ]
    },
    {
        group: 'Pengaturan Display',
        icon: '📺',
        fields: [
            { key: 'display_refresh_interval', label: 'Interval Refresh (detik)', type: 'number', placeholder: '300' },
            { key: 'display_theme', label: 'Tema Display', type: 'select', options: [
                { value: 'light', label: 'Light' },
                { value: 'dark', label: 'Dark' },
            ]},
            { key: 'display_show_logo', label: 'Tampilkan Logo', type: 'toggle' },
            { key: 'display_announcement_scroll', label: 'Scroll Pengumuman', type: 'toggle' },
        ]
    },
    {
        group: 'Jam Operasional',
        icon: '⏰',
        fields: [
            { key: 'working_hours_start', label: 'Jam Mulai', type: 'time' },
            { key: 'working_hours_end', label: 'Jam Selesai', type: 'time' },
        ]
    },
];

const fetchSettings = async () => {
    loading.value = true;
    try {
        const response = await axios.get('/api/settings');
        settings.value = response.data;
    } catch (error) {
        console.error("Error fetching settings:", error);
    } finally {
        loading.value = false;
    }
};

const saveSettings = async () => {
    saving.value = true;
    saved.value = false;
    try {
        await axios.post('/api/settings', { settings: settings.value });
        saved.value = true;
        setTimeout(() => saved.value = false, 3000);
    } catch (error) {
        console.error("Error saving settings:", error);
    } finally {
        saving.value = false;
    }
};

const onLogoSelect = (event) => {
    const file = event.target.files[0];
    if (file) {
        logoFile.value = file;
    }
};

const uploadLogo = async () => {
    if (!logoFile.value) return;
    
    uploadingLogo.value = true;
    try {
        const formData = new FormData();
        formData.append('logo', logoFile.value);
        
        const response = await axios.post('/api/settings/logo', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        
        settings.value.app_logo = response.data.path;
        logoFile.value = null;
        
        // Reset file input
        const fileInput = document.getElementById('logo-upload');
        if (fileInput) fileInput.value = '';
        
    } catch (error) {
        console.error("Error uploading logo:", error);
        alert('Gagal upload logo. Pastikan file adalah gambar (max 2MB).');
    } finally {
        uploadingLogo.value = false;
    }
};

onMounted(() => {
    fetchSettings();
});
</script>

<template>
    <Head title="Pengaturan" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Pengaturan Aplikasi
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-4xl sm:px-6 lg:px-8">
                <div v-if="loading" class="text-center py-12">Loading...</div>

                <div v-else class="space-y-6">
                    <!-- Logo Upload Section -->
                    <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-100 dark:border-gray-600">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <span>🖼️</span>
                                Logo Aplikasi
                            </h3>
                        </div>
                        <div class="p-6">
                            <div class="flex items-start gap-6">
                                <!-- Current Logo Preview -->
                                <div class="flex-shrink-0">
                                    <div class="w-32 h-32 rounded-xl border-2 border-dashed border-gray-300 dark:border-gray-600 flex items-center justify-center overflow-hidden bg-gray-50 dark:bg-gray-700">
                                        <img v-if="settings.app_logo" 
                                             :src="settings.app_logo" 
                                             alt="Logo" 
                                             class="w-full h-full object-contain" />
                                        <div v-else class="text-center text-gray-400">
                                            <svg class="w-12 h-12 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                            </svg>
                                            <p class="text-xs mt-1">No Logo</p>
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- Upload Form -->
                                <div class="flex-1">
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                        Upload Logo Baru
                                    </label>
                                    <div class="flex items-center gap-3">
                                        <input 
                                            id="logo-upload"
                                            type="file" 
                                            accept="image/*"
                                            @change="onLogoSelect"
                                            class="block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 dark:file:bg-indigo-900 dark:file:text-indigo-300" />
                                        <button 
                                            v-if="logoFile"
                                            @click="uploadLogo"
                                            :disabled="uploadingLogo"
                                            class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 disabled:opacity-50 text-sm font-medium whitespace-nowrap">
                                            {{ uploadingLogo ? 'Uploading...' : 'Upload' }}
                                        </button>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-2">Format: JPG, PNG, GIF, SVG. Maksimal 2MB.</p>
                                    <p v-if="logoFile" class="text-sm text-indigo-600 mt-2">
                                        File dipilih: {{ logoFile.name }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Settings Groups -->
                    <div v-for="group in settingsSchema" :key="group.group" 
                         class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden">
                        <div class="px-6 py-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-100 dark:border-gray-600">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-white flex items-center gap-2">
                                <span>{{ group.icon }}</span>
                                {{ group.group }}
                            </h3>
                        </div>
                        <div class="p-6 space-y-4">
                            <div v-for="field in group.fields" :key="field.key">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
                                    {{ field.label }}
                                </label>
                                
                                <!-- Text Input -->
                                <input v-if="field.type === 'text' || field.type === 'email' || field.type === 'number'"
                                       v-model="settings[field.key]"
                                       :type="field.type"
                                       :placeholder="field.placeholder"
                                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                
                                <!-- Time Input -->
                                <input v-else-if="field.type === 'time'"
                                       v-model="settings[field.key]"
                                       type="time"
                                       class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white" />
                                
                                <!-- Textarea -->
                                <textarea v-else-if="field.type === 'textarea'"
                                          v-model="settings[field.key]"
                                          :placeholder="field.placeholder"
                                          rows="2"
                                          class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"></textarea>
                                
                                <!-- Select -->
                                <select v-else-if="field.type === 'select'"
                                        v-model="settings[field.key]"
                                        class="w-full rounded-lg border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                                    <option v-for="opt in field.options" :key="opt.value" :value="opt.value">
                                        {{ opt.label }}
                                    </option>
                                </select>
                                
                                <!-- Toggle -->
                                <div v-else-if="field.type === 'toggle'" class="flex items-center">
                                    <button @click="settings[field.key] = settings[field.key] === 'true' ? 'false' : 'true'"
                                            :class="settings[field.key] === 'true' ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-600'"
                                            class="relative inline-flex h-6 w-11 flex-shrink-0 cursor-pointer rounded-full transition-colors duration-200 ease-in-out focus:outline-none">
                                        <span :class="settings[field.key] === 'true' ? 'translate-x-5' : 'translate-x-0'"
                                              class="pointer-events-none inline-block h-5 w-5 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out mt-0.5 ml-0.5"></span>
                                    </button>
                                    <span class="ml-3 text-sm text-gray-600 dark:text-gray-400">
                                        {{ settings[field.key] === 'true' ? 'Aktif' : 'Nonaktif' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Save Button -->
                    <div class="flex justify-end gap-4 items-center">
                        <span v-if="saved" class="text-green-600 flex items-center gap-1">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                            Tersimpan!
                        </span>
                        <button @click="saveSettings" 
                                :disabled="saving"
                                class="px-6 py-3 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition font-medium disabled:opacity-50">
                            {{ saving ? 'Menyimpan...' : 'Simpan Pengaturan' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
