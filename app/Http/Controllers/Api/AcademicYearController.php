<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;

class AcademicYearController extends Controller
{
    public function index()
    {
        return AcademicYear::orderBy('name', 'desc')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'semester' => 'required|in:odd,even',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_active'] ?? false) {
             AcademicYear::where('is_active', true)->update(['is_active' => false]);
        }

        return AcademicYear::create($validated);
    }

    public function show(AcademicYear $academicYear)
    {
        return $academicYear;
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $validated = $request->validate([
            'name' => 'required',
            'semester' => 'required|in:odd,even',
            'is_active' => 'boolean',
        ]);

        if ($validated['is_active'] ?? false) {
             AcademicYear::where('id', '!=', $academicYear->id)->update(['is_active' => false]);
        }

        $academicYear->update($validated);
        return $academicYear;
    }

    public function destroy(AcademicYear $academicYear)
    {
        $academicYear->delete();
        return response()->noContent();
    }
}
