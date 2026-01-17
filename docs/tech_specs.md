# Technical Specifications

## Technology Stack
- **Backend Language**: PHP 8.3
- **Framework**: Laravel 12 (Latest)
- **Database**: MySQL
- **Frontend**: Vue.js (SPA)
- **Styling**: TailwindCSS (recommended for modern UI)

## Modules

### 1. Module Master
Manages the core data required for scheduling.
- **Dosen**: Lecturers data (Name, NIDN, Specialization).
- **Ruangan**: Room data (Name, Capacity, Type: Theory/Lab).
- **Program Studi**: Study programs.
- **Matakuliah**: Courses (Name, Code, SKS, Semester, Lab/Theory requirement).

### 2. Module Utama (Core)
- **Jadwal Perkuliahan (Backend)**: 
  - Interface for admins/staff to manage schedules.
  - Conflict detection engine (same time/room, same time/dosen, same time/class).
- **Jadwal Display (Frontend)**: 
  - Public facing view for students and lecturers.
  - "Tv Display" mode for hallway screens.
  - Filter by Prodi, Semester, or Room.

### 3. Module Pendukung (Support)
- **User Role ACL**: 
  - Role-based access control (Admin, Prodi, Dosen).
  - Uses `spatie/laravel-permission` (Recommended).
- **App Settings**: 
  - Academic Year configuration (e.g., 2024/2025 Ganjil).
  - General application info (Faculty Name, Logo).

### 4. Utilitas (Utilities)
- **Pengumuman**: 
  - Simple announcement system running text or modal on the Display module.

## Recommended Libraries
- **ACL**: `spatie/laravel-permission`
- **Excel Import/Export**: `maatwebsite/excel` (for bulk data upload)
- **Frontend State**: `Pinia` (Vue store)
- **Router**: `Vue Router`
