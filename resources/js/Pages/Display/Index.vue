<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import { Head } from '@inertiajs/vue3';
import axios from 'axios';

const currentTime = ref(new Date());
const schedules = ref([]);
const announcements = ref([]);
const programStudis = ref([]);
const selectedProdiId = ref('');
const settings = ref({});
const loading = ref(true);
let timer = null;

const formattedDate = computed(() => {
    return currentTime.value.toLocaleDateString('id-ID', {
        weekday: 'long',
        year: 'numeric',
        month: 'long',
        day: 'numeric'
    });
});

const formattedTime = computed(() => {
    return currentTime.value.toLocaleTimeString('id-ID', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
});

const facultyName = computed(() => settings.value.faculty_name || '');
const appLogo = computed(() => settings.value.app_logo || null);

const dayLabels = {
    mon: 'Senin', tue: 'Selasa', wed: 'Rabu', thu: 'Kamis', fri: 'Jumat', sat: 'Sabtu', sun: 'Minggu'
};

const todayDate = computed(() => {
    return currentTime.value.toISOString().split('T')[0];
});

const todaySchedules = computed(() => {
    return schedules.value.filter(s => {
        const matchesDate = s.schedule_date === todayDate.value;
        const matchesProdi = !selectedProdiId.value || s.matakuliah?.program_studi?.id == selectedProdiId.value;
        return matchesDate && s.status !== 'cancelled' && matchesProdi;
    });
});

const getStatus = (startTime, endTime) => {
    const now = currentTime.value;
    const [startHour, startMin] = startTime.split(':').map(Number);
    const [endHour, endMin] = endTime.split(':').map(Number);
    
    const startDate = new Date(now);
    startDate.setHours(startHour, startMin, 0);
    
    const endDate = new Date(now);
    endDate.setHours(endHour, endMin, 0);
    
    if (now >= startDate && now <= endDate) return 'ongoing';
    if (now < startDate) return 'upcoming';
    return 'finished';
};

const getStatusClass = (status) => {
    if (status === 'ongoing') return 'bg-emerald-100 text-emerald-700 border-emerald-300';
    if (status === 'upcoming') return 'bg-sky-100 text-sky-700 border-sky-300';
    return 'bg-gray-100 text-gray-500 border-gray-300';
};

const getStatusLabel = (status) => {
    if (status === 'ongoing') return 'Berlangsung';
    if (status === 'upcoming') return 'Akan Datang';
    return 'Selesai';
};

const fetchData = async () => {
    try {
        const [jadwalRes, announcementRes, settingsRes, prodiRes] = await Promise.all([
            axios.get('/api/jadwals'),
            axios.get('/api/announcements'),
            axios.get('/api/settings'),
            axios.get('/api/program-studis'),
        ]);
        schedules.value = jadwalRes.data;
        announcements.value = announcementRes.data.filter(a => a.is_active);
        settings.value = settingsRes.data;
        programStudis.value = prodiRes.data;
    } catch (error) {
        console.error("Error fetching data:", error);
    } finally {
        loading.value = false;
    }
};

const ongoingCount = computed(() => {
    return todaySchedules.value.filter(s => getStatus(s.start_time, s.end_time) === 'ongoing').length;
});

onMounted(() => {
    fetchData();
    timer = setInterval(() => {
        currentTime.value = new Date();
    }, 1000);

    // Refresh data every 5 minutes
    setInterval(fetchData, 300000);
});

onUnmounted(() => {
    clearInterval(timer);
});
</script>

<template>
    <Head title="Display Jadwal" />
    
    <div class="min-h-screen bg-gradient-to-br from-slate-50 via-white to-blue-50 text-slate-800 p-8 overflow-hidden">
        <!-- Header -->
        <header class="flex justify-between items-center mb-8">
            <div class="flex items-center gap-5">
                <!-- Logo with fallback to default icon -->
                <div class="w-20 h-20 flex items-center justify-center overflow-hidden" 
                     :class="appLogo ? '' : 'rounded-3xl bg-gradient-to-br from-indigo-500 to-violet-600 shadow-xl shadow-indigo-200'">
                    <img v-if="appLogo" :src="appLogo" alt="Logo" class="w-full h-full object-contain" />
                    <svg v-else xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="white" class="w-10 h-10">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.26 10.147a60.438 60.438 0 0 0-.491 6.347A48.627 48.627 0 0 1 12 20.904a48.627 48.627 0 0 1 8.232-4.41 60.46 60.46 0 0 0-.491-6.347m-15.482 0a50.636 50.636 0 0 0-2.658-.813A59.906 59.906 0 0 1 12 3.493a59.903 59.903 0 0 1 10.399 5.84c-.896.248-1.783.52-2.658.814m-15.482 0A50.717 50.717 0 0 1 12 13.489a50.702 50.702 0 0 1 7.74-3.342M6.75 15a.75.75 0 1 0 0-1.5.75.75 0 0 0 0 1.5Zm0 0v-3.675A55.378 55.378 0 0 1 12 8.443m-7.007 11.55A5.981 5.981 0 0 0 6.75 15.75v-1.5" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">
                        {{ facultyName }}
                    </h1>
                    <p class="text-slate-500 text-xl mt-1">Jadwal Kuliah - {{ formattedDate }}</p>
                </div>
            </div>
            
            <div class="text-right bg-white rounded-3xl px-8 py-5 shadow-xl shadow-slate-200/50 border border-slate-100">
                <div class="text-5xl font-bold tracking-tight bg-gradient-to-r from-indigo-600 to-violet-600 bg-clip-text text-transparent">
                    {{ formattedTime }}
                </div>
                <div class="text-slate-500 text-lg mt-1">{{ formattedDate }}</div>
            </div>
        </header>

        <div class="grid grid-cols-12 gap-8 h-[calc(100vh-200px)]">
            <!-- Schedule Table -->
            <div class="col-span-9 bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xl shadow-slate-200/50">
                <div class="bg-gradient-to-r from-indigo-500 to-violet-500 px-8 py-5 flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-white flex items-center gap-3">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-7 h-7">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        Jadwal Perkuliahan
                    </h2>
                    
                    <!-- Prodi Filter Dropdown -->
                    <div class="flex items-center gap-3">
                        <span class="text-white/80 text-sm font-medium">Filter Prodi:</span>
                        <select 
                            v-model="selectedProdiId"
                            class="bg-white/10 border border-white/20 text-white rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-white/50 focus:border-transparent outline-none cursor-pointer hover:bg-white/20 transition-all [&>option]:text-slate-800"
                        >
                            <option value="">Semua Program Studi</option>
                            <option v-for="prodi in programStudis" :key="prodi.id" :value="prodi.id">
                                {{ prodi.name }}
                            </option>
                        </select>
                    </div>
                </div>
                
                <div v-if="loading" class="flex items-center justify-center h-64">
                    <div class="text-slate-400">Loading...</div>
                </div>

                <div v-else-if="todaySchedules.length === 0" class="flex items-center justify-center h-64">
                    <div class="text-center text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-16 h-16 mx-auto mb-4 opacity-50">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                        </svg>
                        <p class="text-xl">Tidak ada jadwal hari ini</p>
                    </div>
                </div>

                <div v-else class="overflow-auto max-h-[calc(100%-76px)]">
                    <table class="w-full">
                        <thead class="bg-slate-50 sticky top-0">
                            <tr class="text-slate-500 text-sm uppercase tracking-wider border-b border-slate-200">
                                <th class="px-6 py-5 text-left font-semibold">Waktu</th>
                                <th class="px-6 py-5 text-left font-semibold">Program Studi</th>
                                <th class="px-6 py-5 text-left font-semibold">Matakuliah</th>
                                <th class="px-6 py-5 text-left font-semibold">Dosen</th>
                                <th class="px-6 py-5 text-left font-semibold">Ruangan</th>
                                <th class="px-6 py-5 text-left font-semibold">Kelas</th>
                                <th class="px-6 py-5 text-center font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <tr v-for="schedule in todaySchedules" :key="schedule.id" 
                                class="hover:bg-slate-50/50 transition-all duration-200"
                                :class="{ 'bg-emerald-50/50': getStatus(schedule.start_time, schedule.end_time) === 'ongoing' }">
                                <td class="px-6 py-5">
                                    <span class="font-mono text-xl font-bold text-indigo-600">
                                        {{ schedule.start_time?.substring(0,5) }} - {{ schedule.end_time?.substring(0,5) }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="font-semibold text-slate-700 bg-slate-100 px-3 py-1 rounded-lg text-sm">
                                        {{ schedule.matakuliah?.program_studi?.name || '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="font-bold text-slate-800 text-lg">{{ schedule.matakuliah?.name || '-' }}</span>
                                </td>
                                <td class="px-6 py-5 text-slate-600">{{ schedule.dosen?.name || '-' }}</td>
                                <td class="px-6 py-5">
                                    <span class="px-4 py-2 rounded-xl bg-violet-100 text-violet-700 font-semibold">
                                        {{ schedule.ruangan?.name || '-' }}
                                    </span>
                                </td>
                                <td class="px-6 py-5">
                                    <span class="font-bold text-slate-700 text-lg">{{ schedule.class_code }}</span>
                                </td>
                                <td class="px-6 py-5 text-center">
                                    <span :class="getStatusClass(getStatus(schedule.start_time, schedule.end_time))" 
                                          class="px-5 py-2.5 rounded-full text-sm font-bold border-2 inline-flex items-center gap-2">
                                        <span v-if="getStatus(schedule.start_time, schedule.end_time) === 'ongoing'" class="w-2.5 h-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                        {{ getStatusLabel(getStatus(schedule.start_time, schedule.end_time)) }}
                                    </span>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Announcements Sidebar -->
            <div class="col-span-3 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-xl shadow-slate-200/50 h-full flex flex-col">
                    <div class="bg-gradient-to-r from-amber-400 to-orange-500 px-6 py-5">
                        <h2 class="text-xl font-bold text-white flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="w-6 h-6">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.34 15.84c-.688-.06-1.386-.09-2.09-.09H7.5a4.5 4.5 0 1 1 0-9h.75c.704 0 1.402-.03 2.09-.09m0 9.18c.253.962.584 1.892.985 2.783.247.55.06 1.21-.463 1.511l-.657.38c-.551.318-1.26.117-1.527-.461a20.845 20.845 0 0 1-1.44-4.282m3.102.069a18.03 18.03 0 0 1-.59-4.59c0-1.586.205-3.124.59-4.59m0 9.18a23.848 23.848 0 0 1 8.835 2.535M10.34 6.66a23.847 23.847 0 0 0 8.835-2.535m0 0A23.74 23.74 0 0 0 18.795 3m.38 1.125a23.91 23.91 0 0 1 1.014 5.395m-1.014 8.855c-.118.38-.245.754-.38 1.125m.38-1.125a23.91 23.91 0 0 0 1.014-5.395m0-3.46c.495.413.811 1.035.811 1.73 0 .695-.316 1.317-.811 1.73m0-3.46a24.347 24.347 0 0 1 0 3.46" />
                            </svg>
                            Pengumuman
                        </h2>
                    </div>
                    
                    <div class="p-6 space-y-5 flex-1 overflow-y-auto">
                        <div v-if="announcements.length === 0" class="text-center text-slate-400 py-8">
                            Tidak ada pengumuman
                        </div>
                        <div v-for="announcement in announcements" :key="announcement.id" 
                             class="p-5 rounded-2xl bg-gradient-to-br from-amber-50 to-orange-50 border-2 border-amber-200/50">
                            <h3 class="font-bold text-amber-700 text-lg mb-2">{{ announcement.title }}</h3>
                            <p class="text-slate-600 leading-relaxed text-sm">{{ announcement.content }}</p>
                        </div>

                        <!-- Stats -->
                        <div class="mt-auto grid grid-cols-2 gap-4 pt-4">
                            <div class="p-5 rounded-2xl bg-gradient-to-br from-indigo-50 to-violet-50 border-2 border-indigo-200/50 text-center">
                                <div class="text-4xl font-bold text-indigo-600">{{ todaySchedules.length }}</div>
                                <div class="text-sm text-slate-500 mt-1 font-medium">Total Kelas</div>
                            </div>
                            <div class="p-5 rounded-2xl bg-gradient-to-br from-emerald-50 to-teal-50 border-2 border-emerald-200/50 text-center">
                                <div class="text-4xl font-bold text-emerald-600">{{ ongoingCount }}</div>
                                <div class="text-sm text-slate-500 mt-1 font-medium">Berlangsung</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <footer class="mt-6 text-center text-slate-400 text-sm">
            <p>&copy; {{ new Date().getFullYear() }} {{ facultyName || 'Fakultas Ilmu Komputer' }} - Sistem Informasi Jadwal Perkuliahan</p>
        </footer>
    </div>
</template>

<style scoped>
::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}
::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}
::-webkit-scrollbar-thumb {
    background: #c7d2fe;
    border-radius: 10px;
}
::-webkit-scrollbar-thumb:hover {
    background: #a5b4fc;
}
</style>
