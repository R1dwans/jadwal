<script setup>
import { ref, computed } from 'vue';
import Modal from '@/Components/Modal.vue';
import SecondaryButton from '@/Components/SecondaryButton.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import { ArrowUpTrayIcon, DocumentArrowDownIcon, XMarkIcon, CheckCircleIcon, ExclamationCircleIcon } from '@heroicons/vue/24/outline';
import axios from 'axios';

const props = defineProps({
    show: Boolean,
    programStudis: {
        type: Array,
        default: () => []
    }
});

const emit = defineEmits(['close', 'success']);

// State
const file = ref(null);
const isDragging = ref(false);
const previewData = ref(null);
const isAnalyzing = ref(false);
const isImporting = ref(false);
const importErrors = ref({});

// Reset & Close
const reset = () => {
    file.value = null;
    previewData.value = null;
    importErrors.value = {};
};

const close = () => {
    reset();
    emit('close');
};

// Drag & Drop Handlers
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
        e.target.value = ''; // Reset input to allow re-selecting same file
    }
};

const handleFile = (selectedFile) => {
    // Relaxed type check
    const validExtensions = ['.xlsx', '.xls', '.csv'];
    const extension = '.' + selectedFile.name.split('.').pop().toLowerCase();

    if (validExtensions.includes(extension) || selectedFile.type.includes('spreadsheet') || selectedFile.type.includes('csv') || selectedFile.type.includes('excel')) {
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
        const response = await axios.post('/api/matakuliahs/preview', formData, {
            headers: { 'Content-Type': 'multipart/form-data' }
        });
        
        // Add selected property to each row (default true)
        previewData.value = response.data.map(row => ({
            ...row,
            selected: true
        }));
        
    } catch (error) {
        console.error('Analysis failed:', error);
        alert('Failed to analyze file.');
    } finally {
        isAnalyzing.value = false;
    }
};

// Computed Properties
const validCount = computed(() => {
    if (!previewData.value) return 0;
    return previewData.value.filter(row => row.status === 'valid').length;
});

const validSelectedCount = computed(() => {
    if (!previewData.value) return 0;
    return previewData.value.filter(row => row.status === 'valid' && row.selected).length;
});

const hasErrors = computed(() => {
    if (!previewData.value) return false;
    return previewData.value.some(row => row.status === 'error');
});

const allSelected = computed(() => {
    if (!previewData.value || previewData.value.length === 0) return false;
    return previewData.value.every(row => row.selected);
});

// Selection Logic
const toggleAll = () => {
    if (!previewData.value) return;
    
    const newState = !allSelected.value;
    previewData.value.forEach(row => {
        row.selected = newState;
    });
};

// Mapping Logic
const uniqueMissingProdis = computed(() => {
    if (!previewData.value) return [];
    const missing = new Set();
    previewData.value.forEach(row => {
        if (row.errors && row.errors.includes('Program Studi not found') && row.prodi_name) {
            missing.add(row.prodi_name);
        }
    });
    return Array.from(missing);
});

const uniqueMissingTypes = computed(() => {
    if (!previewData.value) return [];
    const missing = new Set();
    previewData.value.forEach(row => {
        if (row.errors && row.errors.some(e => e.includes('Invalid Type')) && row.type) {
            missing.add(row.type);
        }
    });
    return Array.from(missing);
});

const fixProdi = (row, prodiId) => {
    const prodi = props.programStudis.find(p => p.id == prodiId);
    if (prodi) {
        row.prodi_id = prodi.id;
        row.prodi_name = prodi.name; 
        
        // Remove error
        row.errors = row.errors.filter(e => e !== 'Program Studi not found');
        
        // Re-evaluate status
        if (row.errors.length === 0) {
            row.status = 'valid';
        }
    }
};

const fixType = (row, newType) => {
    if (newType) {
        row.type = newType;
        
        // Remove error
        row.errors = row.errors.filter(e => !e.includes('Invalid Type'));
        
        // Re-evaluate status
        if (row.errors.length === 0) {
            row.status = 'valid';
        }
    }
};

const bulkMapProdi = (invalidName, targetId) => {
    const prodi = props.programStudis.find(p => p.id == targetId);
    if (!prodi) return;

    previewData.value.forEach(row => {
        if (row.prodi_name === invalidName && row.errors.includes('Program Studi not found')) {
            row.prodi_id = prodi.id;
            row.prodi_name = prodi.name;
            
            // Remove error
            row.errors = row.errors.filter(e => e !== 'Program Studi not found');
            
            // Re-evaluate status
            if (row.errors.length === 0) {
                row.status = 'valid';
                row.selected = true; // Auto select corrected
            }
        }
    });
};

const bulkMapType = (invalidType, targetType) => {
    if (!targetType) return;

    previewData.value.forEach(row => {
        if (row.type === invalidType && row.errors.some(e => e.includes('Invalid Type'))) {
            row.type = targetType;
            
            // Remove error
            row.errors = row.errors.filter(e => !e.includes('Invalid Type'));
            
            // Re-evaluate status
            if (row.errors.length === 0) {
                row.status = 'valid';
                row.selected = true; // Auto select corrected
            }
        }
    });
};

// Async Actions
const downloadTemplate = async () => {
    try {
        const response = await axios.get('/api/matakuliahs/template', {
            responseType: 'blob', // Important for binary files
        });
        
        const url = window.URL.createObjectURL(new Blob([response.data]));
        const link = document.createElement('a');
        link.href = url;
        link.setAttribute('download', 'template_matakuliah.xlsx');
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

    // Filter by Selected AND Valid
    const validRows = previewData.value.filter(row => 
        row.status === 'valid' && row.selected
    );
    
    if (validRows.length === 0) return;

    isImporting.value = true;
    importErrors.value = {};

    try {
        await axios.post('/api/matakuliahs/import', { matakuliahs: validRows });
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
    <Modal :show="show" @close="close" maxWidth="4xl">
        <div class="p-6">
            <div class="flex items-center justify-between mb-6">
                <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
                    Import Matakuliah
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
                        <span class="ml-2 text-green-600">{{ validSelectedCount }} selected valid</span>
                        <span class="text-gray-400 mx-1">/</span>
                        <span class="text-gray-500">{{ validCount }} total valid</span>
                        <span class="ml-2" :class="hasErrors ? 'text-red-600' : 'text-gray-500'">({{ previewData.length - validCount }} invalid)</span>
                    </div>
                    <button @click="reset" class="text-sm text-indigo-600 hover:text-indigo-500">
                        Upload different file
                    </button>
                </div>

                <!-- Bulk Mapping Section -->
                <div v-if="uniqueMissingProdis.length > 0 || uniqueMissingTypes.length > 0" class="mb-6 p-4 bg-yellow-50 rounded-lg border border-yellow-200 dark:bg-yellow-900/20 dark:border-yellow-700">
                    <h3 class="text-sm font-bold text-yellow-800 dark:text-yellow-200 mb-2">Bulk Map Data</h3>
                    
                    <!-- Prodi Mapping -->
                    <div v-if="uniqueMissingProdis.length > 0" class="mb-4 last:mb-0">
                        <h4 class="text-xs font-semibold text-yellow-700 dark:text-yellow-300 mb-1 uppercase tracking-wider">Program Studi</h4>
                        <div class="grid gap-3">
                            <div v-for="name in uniqueMissingProdis" :key="name" class="flex items-center gap-3">
                                <span class="text-sm text-gray-700 dark:text-gray-300 w-1/3 truncate" :title="name">
                                    "{{ name }}"
                                </span>
                                <span class="text-gray-400">→</span>
                                <select 
                                    @change="bulkMapProdi(name, $event.target.value)"
                                    class="flex-1 text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                >
                                    <option value="">Select correct Program Studi...</option>
                                    <option v-for="p in programStudis" :key="p.id" :value="p.id">{{ p.name }}</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Type Mapping -->
                    <div v-if="uniqueMissingTypes.length > 0">
                        <h4 class="text-xs font-semibold text-yellow-700 dark:text-yellow-300 mb-1 uppercase tracking-wider">Tipe Matakuliah</h4>
                        <div class="grid gap-3">
                            <div v-for="type in uniqueMissingTypes" :key="type" class="flex items-center gap-3">
                                <span class="text-sm text-gray-700 dark:text-gray-300 w-1/3 truncate" :title="type">
                                    "{{ type }}"
                                </span>
                                <span class="text-gray-400">→</span>
                                <select 
                                    @change="bulkMapType(type, $event.target.value)"
                                    class="flex-1 text-sm rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                                >
                                    <option value="">Select correct Type...</option>
                                    <option value="theory">Teori</option>
                                    <option value="practicum">Praktikum</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="border rounded-lg overflow-hidden max-h-96 overflow-y-auto mb-6 dark:border-gray-700">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-50 dark:bg-gray-800">
                            <tr>
                                <th scope="col" class="px-4 py-3 text-left">
                                    <input type="checkbox" :checked="allSelected" @change="toggleAll" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />
                                </th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Code</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">SKS</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sem</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Prodi</th>
                                <th scope="col" class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
                            <tr v-for="(row, index) in previewData" :key="index" :class="row.status === 'error' ? 'bg-red-50 dark:bg-red-900/10' : ''">
                                <td class="px-4 py-3">
                                    <input type="checkbox" v-model="row.selected" class="rounded border-gray-300 text-indigo-600 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600" />
                                </td>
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
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-300">{{ row.code }}</td>
                                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-300">{{ row.name }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ row.sks }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">{{ row.semester }}</td>
                                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                    <div v-if="row.errors && row.errors.includes('Program Studi not found')" class="min-w-[150px]">
                                        <select 
                                            @change="fixProdi(row, $event.target.value)"
                                            class="w-full text-xs rounded border-red-300 focus:border-indigo-500 focus:ring-indigo-500 text-gray-700"
                                        >
                                            <option value="">Pilih Map...</option>
                                            <option v-for="p in programStudis" :key="p.id" :value="p.id">{{ p.name }}</option>
                                        </select>
                                    </div>
                                    <span v-else>{{ row.prodi_name || '-' }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm">
                                    <div v-if="row.errors && row.errors.some(e => e.includes('Invalid Type'))">
                                        <select 
                                            @change="fixType(row, $event.target.value)"
                                            class="w-full text-xs rounded border-red-300 focus:border-indigo-500 focus:ring-indigo-500 text-gray-700"
                                        >
                                            <option value="">Pilih...</option>
                                            <option value="theory">Teori</option>
                                            <option value="practicum">Praktikum</option>
                                        </select>
                                    </div>
                                    <span v-else :class="row.type === 'theory' ? 'px-2 py-1 bg-blue-100 text-blue-800 rounded' : 'px-2 py-1 bg-purple-100 text-purple-800 rounded'">
                                        {{ row.type === 'theory' ? 'Teori' : (row.type === 'practicum' ? 'Praktikum' : row.type) }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="flex justify-end gap-3">
                    <SecondaryButton @click="reset">Cancel</SecondaryButton>
                    <PrimaryButton @click="importData" :disabled="validSelectedCount === 0 || isImporting">
                         <svg v-if="isImporting" class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Import {{ validSelectedCount }} Rows
                    </PrimaryButton>
                </div>
            </div>
        </div>
    </Modal>
</template>
