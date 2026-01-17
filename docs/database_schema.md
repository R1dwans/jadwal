# Database Schema Design

## Users & ACL
- `users`: id, name, email, password, role_id
- `roles`: id, name (admin, prodi, dosen)
- `permissions`: id, name

## Master Data
- `dosens`
  - id
  - nidn (unique)
  - name
  - email
  - created_at, updated_at

- `ruangans`
  - id
  - code (unique)
  - name
  - capacity
  - type (enum: 'theory', 'lab')
  - created_at, updated_at

- `program_studis`
  - id
  - code (unique)
  - name
  - created_at, updated_at

- `matakuliahs`
  - id
  - code (unique)
  - name
  - sks
  - semester
  - prodi_id (FK -> program_studis.id)
  - type (enum: 'theory', 'practicum')
  - created_at, updated_at

## Core: Scheduling
- `academic_years`
  - id
  - name (e.g., "2024/2025")
  - semester (enum: 'odd', 'even')
  - is_active (boolean)

- `jadwals`
  - id
  - academic_year_id (FK)
  - matakuliah_id (FK)
  - dosen_id (FK)
  - ruangan_id (FK)
  - day (enum: 'mon', 'tue', 'wed', 'thu', 'fri', 'sat')
  - start_time (time)
  - end_time (time)
  - class_code (e.g., "A", "B")
  - created_at, updated_at

## Utilities
- `announcements`
  - id
  - title
  - content
  - is_active
  - created_at, updated_at

- `settings`
  - key (string, unique)
  - value (text)
