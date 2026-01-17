<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_dosen')->only(['index', 'show']);
        $this->middleware('permission:create_dosen')->only(['store']);
        $this->middleware('permission:edit_dosen')->only(['update']);
        $this->middleware('permission:delete_dosen')->only(['destroy']);
        $this->middleware('permission:create_dosen')->only(['preview', 'import', 'template']);
    }

    public function template()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\DosenTemplateExport, 'template_dosen.xlsx');
    }

    public function preview(Request $request) 
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $rows = \Maatwebsite\Excel\Facades\Excel::toArray(new \App\Imports\DosenImport, $request->file('file'));
        $data = $rows[0] ?? [];

        // Validate duplicates or existing NIDN
        $results = [];
        $existingNidns = Dosen::pluck('nidn')->toArray();

        foreach ($data as $row) {
            // Normalize keys
            $nidn = $row['nidn'] ?? null;
            $name = $row['name'] ?? null;
            $email = $row['email'] ?? null;

            $status = 'valid';
            $errors = [];

            if (!$nidn || !$name) {
                $status = 'error';
                $errors[] = 'NIDN and Name are required';
            }

            if (in_array($nidn, $existingNidns)) {
                $status = 'error';
                $errors[] = 'NIDN already exists';
            }

            $results[] = [
                'nidn' => $nidn,
                'name' => $name,
                'email' => $email,
                'status' => $status,
                'errors' => $errors
            ];
        }

        return response()->json($results);
    }

    public function import(Request $request)
    {
        $data = $request->validate([
            'dosens' => 'required|array',
            'dosens.*.nidn' => 'required|unique:dosens,nidn',
            'dosens.*.name' => 'required',
            'dosens.*.email' => 'nullable|email',
        ]);

        $created = [];
        foreach ($data['dosens'] as $row) {
            $created[] = Dosen::create($row);
        }

        return response()->json(['message' => count($created) . ' Dosen imported successfully']);
    }

    public function index()
    {
        return Dosen::all();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nidn' => 'required|unique:dosens',
            'name' => 'required',
            'email' => 'nullable|email',
        ]);

        return Dosen::create($validated);
    }

    public function show(Dosen $dosen)
    {
        return $dosen;
    }

    public function update(Request $request, Dosen $dosen)
    {
        $validated = $request->validate([
            'nidn' => 'required|unique:dosens,nidn,' . $dosen->id,
            'name' => 'required',
            'email' => 'nullable|email',
        ]);

        $dosen->update($validated);
        return $dosen;
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();
        return response()->noContent();
    }
}
