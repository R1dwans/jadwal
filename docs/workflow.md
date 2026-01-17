# Application Workflow

## 1. Initial Setup
1. **Admin** logs in.
2. **Admin** configures `App Settings`:
   - Set current `Academic Year` (e.g., 2025/2026 Ganjil).
   - Verify `Master Data` (Import/Input Dosen, Ruangan, MK, Prodi).

## 2. Scheduling Process (Backend)
1. **Admin/Prodi** selects `Program Studi` and `Level (Semester)`.
2. **Admin** creates a new Schedule Entry:
   - Select `Matakuliah`.
   - Select `Class` (A, B, C...).
   - Select `Dosen`.
   - Select `Ruangan`.
   - Select `Day` and `Time`.
3. **System Validation**:
   - **Room Conflict**: Is the room already booked at this time?
   - **Dosen Conflict**: Is the lecturer teaching elsewhere at this time?
   - **Class Conflict**: Is this designated class (e.g., Semester 3 Class A) already having another subject?
4. If Valid -> Save to Database.
5. If Invalid -> Show Error/Conflict Warning.

## 3. Public Display (Frontend)
1. **Student/Guest** visits the Display URL.
2. **System** loads schedules for the **Active Semantic Year**.
3. **User** can:
   - View running text `Announcements`.
   - Filter schedule by `Laboratory` or `Theory`.
   - Filter by `Lecturer` to see where they are teaching.
   - Watch the auto-scroll carousel of schedules (TV Mode).

## 4. Updates & Maintenance
- **Admin** can edit schedules (move room/time).
- **Admin** posts new announcements.
- **System** logs changes.
