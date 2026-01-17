<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Jadwal;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_jadwal')->only(['index', 'show']);
        $this->middleware('permission:create_jadwal')->only(['store']);
        $this->middleware('permission:edit_jadwal')->only(['update']);
        $this->middleware('permission:delete_jadwal')->only(['destroy']);
        $this->middleware('permission:cancel_jadwal')->only(['cancel']);
        $this->middleware('permission:reschedule_jadwal')->only(['reschedule']);
    }

    public function index(Request $request)
    {
        $query = Jadwal::with(['matakuliah.programStudi', 'dosen', 'ruangan', 'academicYear']);

        if ($request->has('academic_year_id')) {
            $query->where('academic_year_id', $request->academic_year_id);
        } else {
             // Default to active academic year
             $activeYear = AcademicYear::where('is_active', true)->first();
             if ($activeYear) {
                 $query->where('academic_year_id', $activeYear->id);
             }
        }

        if ($request->has('prodi_id')) {
            $query->whereHas('matakuliah', function($q) use ($request) {
                $q->where('prodi_id', $request->prodi_id);
            });
        }

        return $query->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'matakuliah_id' => 'required|exists:matakuliahs,id',
            'dosen_id' => 'required|exists:dosens,id',
            'ruangan_id' => 'required|exists:ruangans,id',
            'day' => 'required|in:mon,tue,wed,thu,fri,sat,sun',
            'schedule_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'class_code' => 'required',
        ]);

        if ($this->hasConflict($validated)) {
            return response()->json(['message' => 'Schedule Conflict Detected', 'errors' => ['conflict' => ['Time slot conflict detected (Room, Lecturer, or Class occupation).']]], 422);
        }

        return Jadwal::create($validated);
    }

    public function show(Jadwal $jadwal)
    {
        return $jadwal->load(['matakuliah', 'dosen', 'ruangan', 'academicYear']);
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'academic_year_id' => 'required|exists:academic_years,id',
            'matakuliah_id' => 'required|exists:matakuliahs,id',
            'dosen_id' => 'required|exists:dosens,id',
            'ruangan_id' => 'required|exists:ruangans,id',
            'day' => 'required|in:mon,tue,wed,thu,fri,sat,sun',
            'schedule_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'class_code' => 'required',
        ]);

        if ($this->hasConflict($validated, $jadwal->id)) {
            return response()->json(['message' => 'Schedule Conflict Detected', 'errors' => ['conflict' => ['Time slot conflict detected.']]], 422);
        }

        $jadwal->update($validated);
        return $jadwal;
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return response()->noContent();
    }

    public function cancel(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'cancel_reason' => 'required|string|max:255',
        ]);

        $jadwal->update([
            'status' => 'cancelled',
            'cancel_reason' => $validated['cancel_reason'],
        ]);

        return $jadwal->load(['matakuliah', 'dosen', 'ruangan', 'academicYear']);
    }

    public function reschedule(Request $request, Jadwal $jadwal)
    {
        $validated = $request->validate([
            'schedule_date' => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time' => 'required|date_format:H:i|after:start_time',
            'ruangan_id' => 'sometimes|exists:ruangans,id',
        ]);

        $checkData = array_merge($jadwal->toArray(), $validated);
        $checkData['academic_year_id'] = $jadwal->academic_year_id;

        if ($this->hasConflict($checkData, $jadwal->id)) {
            return response()->json(['message' => 'Schedule Conflict Detected on new date/time.'], 422);
        }

        $jadwal->update(array_merge($validated, ['status' => 'rescheduled']));

        return $jadwal->load(['matakuliah', 'dosen', 'ruangan', 'academicYear']);
    }

    private function hasConflict($data, $ignoreId = null)
    {
        $query = Jadwal::where('academic_year_id', $data['academic_year_id'])
            ->where('schedule_date', $data['schedule_date'])
            ->where('status', '!=', 'cancelled')
            ->where(function ($q) use ($data) {
                $q->whereBetween('start_time', [$data['start_time'], $data['end_time']])
                  ->orWhereBetween('end_time', [$data['start_time'], $data['end_time']])
                  ->orWhere(function ($q2) use ($data) {
                      $q2->where('start_time', '<=', $data['start_time'])
                         ->where('end_time', '>=', $data['end_time']);
                  });
            });

        if ($ignoreId) {
            $query->where('id', '!=', $ignoreId);
        }

        // Check Room Conflict
        $roomConflict = (clone $query)->where('ruangan_id', $data['ruangan_id'])->exists();
        if ($roomConflict) return true;

        // Check Dosen Conflict
        $dosenConflict = (clone $query)->where('dosen_id', $data['dosen_id'])->exists();
        if ($dosenConflict) return true;

        // Check Class Conflict (Generic Class Code Check per Prodi/Matakuliah?)
        // Assuming Class Code is unique for a matakuliah session, but maybe we want to prevent same class code having two lessons at same time?
        // Let's stick to Room and Dosen for now as primary hard constraints.
        
        return false;
    }
}
