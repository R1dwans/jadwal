<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Ruangan;
use Illuminate\Http\Request;

class RuanganController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_ruangan')->only(['index', 'show']);
        $this->middleware('permission:create_ruangan')->only(['store']);
        $this->middleware('permission:edit_ruangan')->only(['update']);
        $this->middleware('permission:delete_ruangan')->only(['destroy']);
    }

    public function index()
    {
        return Ruangan::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:ruangans',
            'name' => 'required',
            'capacity' => 'required|integer',
            'type' => 'required|in:theory,lab',
        ]);

        return Ruangan::create($validated);
    }

    public function show(Ruangan $ruangan)
    {
        return $ruangan;
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $validated = $request->validate([
            'code' => 'required|unique:ruangans,code,' . $ruangan->id,
            'name' => 'required',
            'capacity' => 'required|integer',
            'type' => 'required|in:theory,lab',
        ]);

        $ruangan->update($validated);
        return $ruangan;
    }

    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();
        return response()->noContent();
    }
}
