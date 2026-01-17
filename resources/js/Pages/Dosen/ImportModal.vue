<script setup>
import { ref, computed } from 'vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ArrowUpTrayIcon, DocumentArrowDownIcon, XMarkIcon, CheckCircleIcon, ExclamationCircleIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';

const props = defineProps({
    show: Boolean,
});

const emit = defineEmits(['close', 'success']);

const file = ref(null);
const isDragging = ref(false);
const previewData = ref(null);
const isAnalyzing = ref(false);
const isImporting = ref(false);
const importErrors = ref({});

const reset = () => {
    file.value = null;
    previewData.value = null;
    importErrors.value = {};
};

const close = () => {
    reset();
    emit('close');
};

const onDragOver = (e) => {
    e.preventDefault();
    isDragging.value = true;
};

const onDragLeave = () => {
    isDragging.value = false;
};

const onDrop = (e) => {
    e.preventDefault();
    isDragging.value = false;
    if (e.dataTransfer.files.length > 0) {
        handleFile(e.dataTransfer.files[0]);
    }
};

const onFileChange = (e) => {
    if (e.target.files.length > 0) {
        handleFile(e.target.files[0]);
    }
};

const handleFile = (selectedFile) => {
    if (selectedFile.type === 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' || 
        selectedFile.type === 'application/vnd.ms-excel' ||
        selectedFile.name.endsWith('.csv')) {
        file.value = selectedFile;
        analyzeFile();
    } else {
        alert('Please upload an Excel file (.xlsx, .xls) or CSV.');
    }
};

const analyzeFile = async () => {
    if (!file.value) return;
    
    isAnalyzing.value = true;
    previewData.value = null;
    
    const formData = new FormData();
    formData.append('file', file.value);

    try {
        const response = await axios.post('/api/dosens/preview', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        previewData.value = response.data;
    } catch (error) {
        console.error('Analysis failed:', error);
        alert('Failed to analyze file.');
    } finally {
        isAnalyzing.value = false;
    }
};

const validCount = computed(() => {
    if (!previewData.value) return 0;
    return previewData.value.filter(row => row.status === 'valid').length;
});

const hasErrors = computed(() => {
    if (!previewData.value) return false;
    return previewData.value.some(row => row.status === 'error');
});

const downloadTemplate = async () => {
    try {
        const response = await axios.get('/api/dosens/template', {
            responseType: 'blob', // Important for binary files
        });
        
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'template_dosen.xlsx');
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link); 
        window.URL.revokeObjectURL(url);
    } catch (error) {
        console.error('Failed to download template', error);
        alert('Failed to download template');
    }
};

const importData = async () => {
    if (!previewData.value) return;

    const validRows = previewData.value.filter(row => row.status === 'valid');
    if (validRows.length === 0) return;

    isImporting.value = true;
    importErrors.value = {};

    try {
        await axios.post('/api/dosens/import', { dosens: validRows });
        reset();
        emit('success');
        emit('close');
    } catch (error) {
        if (error.response?.data?.errors) {
            importErrors.value = error.response.data.errors;
        } else {
             alert('Import failed: ' + (error.response?.data?.message || 'Unknown error'));
        }
    } finally {
        isImporting.value = false;
    }
};
</script>

<template>
    <Modal :show="show" @close="close" maxWidth="2xl">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    Import Dosen
                </h2>
                <button @click="close" class="text-gray-400 hover:text-gray-500">
                    <XMarkIcon class="h-6 w-6" />
                </button>
            </div>

            <!-- Upload Zone -->
            <div v-if="!previewData" 
                class="border-2 border-dashed rounded-lg p-8 text-center transition-colors duration-200"
                :class="[
                    isDragging 
                        ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-900/10' 
                        : 'border-gray-300 dark:border-gray-700 hover:border-indigo-400'
                ]"
                @dragover="onDragOver"
                @dragleave="onDragLeave"
                @drop="onDrop"
            >
                <div v-if="isAnalyzing" class="py-8">
                     <svg class="animate-spin h-8 w-8 text-indigo-500 mx-auto mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <p class="text-gray-500">Analyzing file...</p>
                </div>
                <div v-else>
                    <ArrowUpTrayIcon class="h-12 w-12 text-gray-400 mx-auto mb-4" />
                    <p class="text-gray-600 dark:text-gray-400 mb-2">
                        Drag and drop your Excel/CSV file here
                    </p>
                    <p class="text-sm text-gray-500 mb-6">
                        or
                        <label class="text-indigo-600 hover:text-indigo-500 cursor-pointer">
                            <span>browse file</span>
                            <input type="file" class="hidden" @change="onFileChange" accept=".xlsx,.xls,.csv" />
                        </label>
                    </p>
                    
                    <button @click="downloadTemplate" class="inline-flex items-center text-sm text-gray-500 hover:text-indigo-600 transition-colors">
                        <DocumentArrowDownIcon class="h-4 w-4 mr-1" />
                        Download Template
                    </button>
                </div>
            </div>

            <!-- Preview Table -->
            <div v-else>
                <div class="flex items-center justify-between mb-4">
                    <div class="text-sm">
                        <span class="font-medium text-gray-900 dark:text-gray-100">Result:</span>
                        <span class="ml-2 text-green-600">{{ validCount }} valid</span>,
                        <span class="ml-1" :class="hasErrors ? 'text-red-600' : 'text-gray-500'">{{ previewData.length - validCount }} invalid</span>
                    </div>
                    <button @click="reset" class="text-sm text-indigo-600 hover:text-indigo-500">
                        Upload different file
                    </button>
                </div>

                <div class="border rounded-lg overflow-hidden max-h-96 overflow-y-auto mb-6 dark:border-gray-700">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">NIDN</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
                            <tr v-for="(row, index) in previewData" :key="index" :class="row.status === 'error' ? 'bg-red-50 dark:bg-red-900/10' : ''">
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <div v-if="row.status === 'valid'" class="text-green-500">
                                        <CheckCircleIcon class="h-5 w-5" />
                                    </div>
                                    <div v-else class="text-red-500 group relative">
                                        <ExclamationCircleIcon class="h-5 w-5 cursor-help" />
                                         <div class="absolute bottom-full left-0 mb-2 w-48 p-2 bg-gray-900 text-white text-xs rounded shadow-lg hidden group-hover:block z-50">
                                            {{ row.errors.join(', ') }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-300">{{ row.nidn }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-300">{{ row.name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ row.email }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end gap-3">
                    <SecondaryButton @click="reset">Cancel</SecondaryButton>
                    <PrimaryButton @click="importData" :disabled="validCount === 0 || isImporting">
                         <svg v-if="isImporting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Import {{ validCount }} Rows
                    </PrimaryButton>
                </div>
            </div>
        </div>
    </Modal>
</template>
