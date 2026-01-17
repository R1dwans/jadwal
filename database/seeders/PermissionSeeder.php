<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class PermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Define permissions
        $permissions = [
            // Master Data
            'view_prodi', 'create_prodi', 'edit_prodi', 'delete_prodi',
            'view_dosen', 'create_dosen', 'edit_dosen', 'delete_dosen',
            'view_ruangan', 'create_ruangan', 'edit_ruangan', 'delete_ruangan',
            'view_matakuliah', 'create_matakuliah', 'edit_matakuliah', 'delete_matakuliah',
            
            // Jadwal
            'view_jadwal', 'create_jadwal', 'edit_jadwal', 'delete_jadwal',
            'cancel_jadwal', 'reschedule_jadwal',
            
            // Pengumuman
            'view_pengumuman', 'create_pengumuman', 'edit_pengumuman', 'delete_pengumuman',
            
            // User Management
            'view_users', 'create_users', 'edit_users', 'delete_users',
            'view_roles', 'create_roles', 'edit_roles', 'delete_roles',
            
            // Dashboard
            'view_dashboard',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }

        // Define role permissions
        $rolePermissions = [
            'admin' => $permissions, // Admin gets all permissions
            
            'prodi' => [
                'view_dashboard',
                'view_matakuliah', 'create_matakuliah', 'edit_matakuliah',
                'view_jadwal', 'create_jadwal', 'edit_jadwal',
                'cancel_jadwal', 'reschedule_jadwal',
                'view_pengumuman',
                'view_dosen', 'view_ruangan', 'view_prodi',
            ],
            
            'dosen' => [
                'view_dashboard',
                'view_jadwal',
                'view_pengumuman',
                'view_matakuliah',
            ],
        ];

        // Assign permissions to roles
        foreach ($rolePermissions as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            $role->syncPermissions($perms);
        }
    }
}
