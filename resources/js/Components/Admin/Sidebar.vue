<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { 
  HomeIcon, 
  AcademicCapIcon, 
  UsersIcon, 
  BuildingOfficeIcon, 
  BookOpenIcon, 
  CalendarIcon, 
  ComputerDesktopIcon,
  Cog6ToothIcon,
  MegaphoneIcon,
  ShieldCheckIcon
} from '@heroicons/vue/24/outline';

const page = usePage();

const permissions = computed(() => page.props.auth?.permissions || []);
const roles = computed(() => page.props.auth?.roles || []);

const hasPermission = (permission) => {
  if (roles.value.includes('admin')) return true;
  return permissions.value.includes(permission);
};

const hasAnyPermission = (perms) => perms.some(p => hasPermission(p));

const menuStructure = [
  {
    header: '',
    items: [
      { name: 'Dashboard', routeName: 'dashboard', icon: HomeIcon, permission: 'view_dashboard' },
    ]
  },
  {
    header: 'Master Data',
    items: [
      { name: 'Program Studi', routeName: 'program-studis.index', icon: AcademicCapIcon, permission: 'view_prodi' },
      { name: 'Dosen', routeName: 'dosens.index', icon: UsersIcon, permission: 'view_dosen' },
      { name: 'Ruangan', routeName: 'ruangans.index', icon: BuildingOfficeIcon, permission: 'view_ruangan' },
      { name: 'Matakuliah', routeName: 'matakuliahs.index', icon: BookOpenIcon, permission: 'view_matakuliah' },
    ]
  },
  {
    header: 'Akademik',
    items: [
      { name: 'Jadwal Kuliah', routeName: 'jadwals.index', icon: CalendarIcon, permission: 'view_jadwal' },
    ]
  },
  {
    header: 'Informasi',
    items: [
      { name: 'Pengumuman', routeName: 'announcements.index', icon: MegaphoneIcon, permission: 'view_pengumuman' },
      { name: 'Display TV', routeName: 'display', icon: ComputerDesktopIcon, external: true, permission: null },
    ]
  },
  {
    header: 'Pengaturan',
    items: [
      { name: 'Users', routeName: 'users.index', icon: UsersIcon, permission: 'view_users' },
      { name: 'Roles', routeName: 'roles.index', icon: ShieldCheckIcon, permission: 'view_roles' },
      { name: 'Permissions', routeName: 'permissions.index', icon: ShieldCheckIcon, permission: 'view_roles' },
      { name: 'Settings', routeName: 'settings.index', icon: Cog6ToothIcon, permission: 'view_roles' },
    ]
  }
];

const navigation = computed(() => {
  return menuStructure.map(group => ({
    ...group,
    items: group.items.filter(item => !item.permission || hasPermission(item.permission))
  })).filter(group => group.items.length > 0);
});

const isActive = (routeName) => {
  if (!routeName) return false;
  return route().current(routeName);
};

const getHref = (item) => {
  if (!item.routeName) return '#';
  return route(item.routeName);
};
</script>

<template>
  <div class="fixed inset-y-0 left-0 z-50 w-64 border-r border-gray-200 bg-white dark:bg-gray-900 dark:border-gray-700 transition-transform duration-300 md:static md:block flex-shrink-0 flex flex-col justify-between h-screen overflow-y-auto w-scroll-hidden">
    <div class="px-4 py-6">
      <!-- Logo -->
      <Link :href="route('dashboard')" class="flex items-center gap-3 mb-8 px-2">
        <span class="grid h-10 w-10 place-content-center rounded-lg bg-gradient-to-br from-indigo-500 to-purple-600 text-white shadow-lg">
            <CalendarIcon class="h-6 w-6" />
        </span>
        <span class="text-xl font-bold text-gray-800 dark:text-gray-100">Jadwal FK</span>
      </Link>

      <!-- Navigation -->
      <nav class="mt-6">
        <div v-for="(group, index) in navigation" :key="index" class="mb-6">
          <p v-if="group.header" class="px-4 text-xs font-semibold text-gray-400 uppercase tracking-wider mb-2 mt-4">
            {{ group.header }}
          </p>
          <ul class="space-y-1">
            <li v-for="item in group.items" :key="item.name">
              <Link
                v-if="item.routeName"
                :href="getHref(item)"
                :target="item.external ? '_blank' : undefined"
                class="flex items-center gap-3 rounded-lg px-4 py-2.5 text-sm font-medium transition-colors"
                :class="isActive(item.routeName) 
                  ? 'bg-indigo-50 text-indigo-700 dark:bg-indigo-900/50 dark:text-indigo-300' 
                  : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white'"
              >
                <component :is="item.icon" class="h-5 w-5 flex-shrink-0" :class="isActive(item.routeName) ? 'text-indigo-600 dark:text-indigo-400' : 'text-gray-400'" />
                <span>{{ item.name }}</span>
                <svg v-if="item.external" class="ml-auto h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" />
                </svg>
              </Link>
            </li>
          </ul>
        </div>
      </nav>
    </div>

    <!-- Footer -->
    <div class="sticky inset-x-0 bottom-0 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900 p-4">
      <div class="flex items-center gap-3">
        <div class="h-10 w-10 rounded-full bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center text-white font-bold text-sm">
          {{ $page.props.auth?.user?.name?.charAt(0)?.toUpperCase() || 'A' }}
        </div>
        <div class="flex-1 min-w-0">
          <p class="text-sm font-medium text-gray-900 dark:text-white truncate">{{ $page.props.auth?.user?.name || 'Admin' }}</p>
          <div class="flex items-center gap-1">
            <span v-for="role in $page.props.auth?.roles" :key="role" class="text-xs bg-indigo-100 text-indigo-700 dark:bg-indigo-900 dark:text-indigo-300 px-1.5 py-0.5 rounded capitalize">
              {{ role }}
            </span>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
