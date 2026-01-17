<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ProgramStudi;
use Illuminate\Http\Request;

class ProgramStudiController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_prodi')->only(['index', 'show']);
        $this->middleware('permission:create_prodi')->only(['store']);
        $this->middleware('permission:edit_prodi')->only(['update']);
        $this->middleware('permission:delete_prodi')->only(['destroy']);
    }

    public function index()
    {
        return ProgramStudi::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:program_studis',
            'name' => 'required',
        ]);

        return ProgramStudi::create($validated);
    }

    public function show(ProgramStudi $programStudi)
    {
        return $programStudi;
    }

    public function update(Request $request, ProgramStudi $programStudi)
    {
        $validated = $request->validate([
            'code' => 'required|unique:program_studis,code,' . $programStudi->id,
            'name' => 'required',
        ]);

        $programStudi->update($validated);
        return $programStudi;
    }

    public function destroy(ProgramStudi $programStudi)
    {
        $programStudi->delete();
        return response()->noContent();
    }
}
