<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Matakuliah;
use Illuminate\Http\Request;

class MatakuliahController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_matakuliah')->only(['index', 'show']);
        $this->middleware('permission:create_matakuliah')->only(['store']);
        $this->middleware('permission:edit_matakuliah')->only(['update']);
        $this->middleware('permission:delete_matakuliah')->only(['destroy']);
        $this->middleware('permission:create_matakuliah')->only(['preview', 'import', 'template']);
    }

    public function template()
    {
        return \Maatwebsite\Excel\Facades\Excel::download(new \App\Exports\MatakuliahTemplateExport, 'template_matakuliah.xlsx');
    }

    public function preview(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ]);

        $rows = \Maatwebsite\Excel\Facades\Excel::toArray(new \App\Imports\MatakuliahImport, $request->file('file'));
        $data = $rows[0] ?? [];

        $results = [];
        $existingCodes = Matakuliah::pluck('code')->toArray();
        $prodis = \App\Models\ProgramStudi::pluck('id', 'name')->toArray(); // Map Name -> ID

        foreach ($data as $row) {
            $code = $row['code'] ?? null;
            $name = $row['name'] ?? null;
            $sks = $row['sks'] ?? 0;
            $semester = $row['semester'] ?? 0;
            $prodiName = $row['prodi_name'] ?? null;
            $type = $row['type'] ?? 'theory';

            $status = 'valid';
            $errors = [];

            if (!$code || !$name) {
                $status = 'error';
                $errors[] = 'Code and Name are required';
            }

            if (in_array($code, $existingCodes)) {
                $status = 'error';
                $errors[] = 'Code already exists';
            }

            if (!isset($prodis[$prodiName])) {
                $status = 'error';
                $errors[] = 'Program Studi not found';
            }

            if (!in_array($type, ['theory', 'practicum'])) {
                $status = 'error';
                $errors[] = 'Invalid Type (theory/practicum)';
            }

            $results[] = [
                'code' => $code,
                'name' => $name,
                'sks' => $sks,
                'semester' => $semester,
                'prodi_name' => $prodiName,
                'prodi_id' => $prodis[$prodiName] ?? null,
                'type' => $type,
                'status' => $status,
                'errors' => $errors
            ];
        }

        return response()->json($results);
    }

    public function import(Request $request)
    {
        $data = $request->validate([
            'matakuliahs' => 'required|array',
            'matakuliahs.*.code' => 'required|unique:matakuliahs,code',
            'matakuliahs.*.name' => 'required',
            'matakuliahs.*.sks' => 'required|integer',
            'matakuliahs.*.semester' => 'required|integer',
            'matakuliahs.*.prodi_id' => 'required|exists:program_studis,id',
            'matakuliahs.*.type' => 'required|in:theory,practicum',
        ]);

        $created = [];
        foreach ($data['matakuliahs'] as $row) {
            $created[] = Matakuliah::create($row);
        }

        return response()->json(['message' => count($created) . ' Matakuliah imported successfully']);
    }

    public function index()
    {
        return Matakuliah::with('programStudi')->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|unique:matakuliahs',
            'name' => 'required',
            'sks' => 'required|integer',
            'semester' => 'required|integer',
            'prodi_id' => 'required|exists:program_studis,id',
            'type' => 'required|in:theory,practicum',
        ]);

        return Matakuliah::create($validated);
    }

    public function show(Matakuliah $matakuliah)
    {
        return $matakuliah->load('programStudi');
    }

    public function update(Request $request, Matakuliah $matakuliah)
    {
        $validated = $request->validate([
            'code' => 'required|unique:matakuliahs,code,' . $matakuliah->id,
            'name' => 'required',
            'sks' => 'required|integer',
            'semester' => 'required|integer',
            'prodi_id' => 'required|exists:program_studis,id',
            'type' => 'required|in:theory,practicum',
        ]);

        $matakuliah->update($validated);
        return $matakuliah;
    }

    public function destroy(Matakuliah $matakuliah)
    {
        try {
            $matakuliah->delete();
            return response()->noContent();
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == 23000) {
                return response()->json([
                    'message' => 'Tidak dapat menghapus Matakuliah ini karena data masih digunakan di Jadwal atau entitas lain.',
                ], 422);
            }
            throw $e;
        }
    }
}
