<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use App\Models\Dosen;
use App\Models\Ruangan;
use App\Models\Matakuliah;
use App\Models\Jadwal;
use App\Models\AcademicYear;
use App\Models\Announcement;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_dashboard');
    }

    public function stats()
    {
        $today = Carbon::today()->toDateString();
        $activeYear = AcademicYear::where('is_active', true)->first();

        return response()->json([
            'total_prodi' => ProgramStudi::count(),
            'total_dosen' => Dosen::count(),
            'total_ruangan' => Ruangan::count(),
            'total_matakuliah' => Matakuliah::count(),
            'jadwal_today' => Jadwal::where('schedule_date', $today)
                ->where('status', '!=', 'cancelled')
                ->count(),
            'jadwal_cancelled_today' => Jadwal::where('schedule_date', $today)
                ->where('status', 'cancelled')
                ->count(),
            'jadwal_rescheduled' => Jadwal::where('status', 'rescheduled')
                ->when($activeYear, fn($q) => $q->where('academic_year_id', $activeYear->id))
                ->count(),
            'active_academic_year' => $activeYear ? [
                'id' => $activeYear->id,
                'name' => $activeYear->name,
                'semester' => $activeYear->semester,
            ] : null,
            'recent_jadwals' => Jadwal::with(['matakuliah', 'dosen', 'ruangan'])
                ->where('schedule_date', '>=', $today)
                ->where('status', '!=', 'cancelled')
                ->orderBy('schedule_date')
                ->orderBy('start_time')
                ->limit(5)
                ->get(),
            'announcements' => Announcement::latest()->limit(3)->get(),
        ]);
    }
}
