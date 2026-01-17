<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import axios from 'axios';

const stats = ref(null);
const loading = ref(true);

const fetchStats = async () => {
    try {
        const response = await axios.get('/api/dashboard/stats');
        stats.value = response.data;
    } catch (error) {
        console.error("Error fetching stats:", error);
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    fetchStats();
});
</script>

<template>
    <Head title="Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                Dashboard
            </h2>
        </template>

        <div class="py-6">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div v-if="loading" class="text-center py-12">Loading...</div>

                <template v-else>
                    <!-- Stats Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                        <!-- Total Prodi -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex items-center">
                                <div class="p-3 rounded-xl bg-indigo-100 dark:bg-indigo-900">
                                    <svg class="w-8 h-8 text-indigo-600 dark:text-indigo-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Program Studi</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ stats.total_prodi }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Dosen -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex items-center">
                                <div class="p-3 rounded-xl bg-green-100 dark:bg-green-900">
                                    <svg class="w-8 h-8 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Dosen</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ stats.total_dosen }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Ruangan -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex items-center">
                                <div class="p-3 rounded-xl bg-purple-100 dark:bg-purple-900">
                                    <svg class="w-8 h-8 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Ruangan</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ stats.total_ruangan }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- Total Matakuliah -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-6 border border-gray-100 dark:border-gray-700">
                            <div class="flex items-center">
                                <div class="p-3 rounded-xl bg-orange-100 dark:bg-orange-900">
                                    <svg class="w-8 h-8 text-orange-600 dark:text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                                    </svg>
                                </div>
                                <div class="ml-4">
                                    <p class="text-sm text-gray-500 dark:text-gray-400">Matakuliah</p>
                                    <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ stats.total_matakuliah }}</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Today Stats -->
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                        <div class="bg-gradient-to-br from-emerald-500 to-teal-600 rounded-2xl shadow-lg p-6 text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-emerald-100">Jadwal Hari Ini</p>
                                    <p class="text-4xl font-bold mt-2">{{ stats.jadwal_today }}</p>
                                </div>
                                <svg class="w-16 h-16 text-emerald-200 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-red-500 to-pink-600 rounded-2xl shadow-lg p-6 text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-red-100">Dibatalkan Hari Ini</p>
                                    <p class="text-4xl font-bold mt-2">{{ stats.jadwal_cancelled_today }}</p>
                                </div>
                                <svg class="w-16 h-16 text-red-200 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-yellow-500 to-orange-600 rounded-2xl shadow-lg p-6 text-white">
                            <div class="flex items-center justify-between">
                                <div>
                                    <p class="text-yellow-100">Dijadwal Ulang</p>
                                    <p class="text-4xl font-bold mt-2">{{ stats.jadwal_rescheduled }}</p>
                                </div>
                                <svg class="w-16 h-16 text-yellow-200 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                        <!-- Upcoming Schedules -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700">
                            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Jadwal Mendatang</h3>
                            </div>
                            <div class="p-6">
                                <div v-if="stats.recent_jadwals.length === 0" class="text-center text-gray-500 py-4">
                                    Tidak ada jadwal mendatang
                                </div>
                                <div v-else class="space-y-4">
                                    <div v-for="jadwal in stats.recent_jadwals" :key="jadwal.id" class="flex items-center p-3 bg-gray-50 dark:bg-gray-700 rounded-xl">
                                        <div class="flex-shrink-0 w-16 text-center">
                                            <p class="text-xs text-gray-500 dark:text-gray-400">{{ jadwal.schedule_date }}</p>
                                            <p class="font-mono text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ jadwal.start_time?.substring(0,5) }}</p>
                                        </div>
                                        <div class="ml-4 flex-1">
                                            <p class="font-medium text-gray-900 dark:text-white">{{ jadwal.matakuliah?.name }}</p>
                                            <p class="text-sm text-gray-500 dark:text-gray-400">{{ jadwal.dosen?.name }} • {{ jadwal.ruangan?.name }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Announcements -->
                        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-100 dark:border-gray-700">
                            <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-700">
                                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Pengumuman Terbaru</h3>
                            </div>
                            <div class="p-6">
                                <div v-if="stats.announcements.length === 0" class="text-center text-gray-500 py-4">
                                    Tidak ada pengumuman
                                </div>
                                <div v-else class="space-y-4">
                                    <div v-for="announcement in stats.announcements" :key="announcement.id" class="p-4 bg-amber-50 dark:bg-amber-900/30 rounded-xl border border-amber-100 dark:border-amber-800">
                                        <h4 class="font-semibold text-amber-800 dark:text-amber-300">{{ announcement.title }}</h4>
                                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ announcement.content }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Academic Year Info -->
                    <div v-if="stats.active_academic_year" class="mt-6 bg-gradient-to-r from-indigo-500 to-purple-600 rounded-2xl shadow-lg p-6 text-white">
                        <div class="flex items-center">
                            <svg class="w-10 h-10 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <div class="ml-4">
                                <p class="text-indigo-200 text-sm">Tahun Akademik Aktif</p>
                                <p class="text-2xl font-bold">{{ stats.active_academic_year.name }} - Semester {{ stats.active_academic_year.semester === 'odd' ? 'Ganjil' : 'Genap' }}</p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
