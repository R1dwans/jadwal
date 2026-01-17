<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\Request;

class AnnouncementController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view_pengumuman')->only(['index', 'show']);
        $this->middleware('permission:create_pengumuman')->only(['store']);
        $this->middleware('permission:edit_pengumuman')->only(['update']);
        $this->middleware('permission:delete_pengumuman')->only(['destroy']);
    }

    public function index()
    {
        return Announcement::where('is_active', true)->latest()->get();
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'is_active' => 'boolean',
        ]);

        return Announcement::create($validated);
    }

    public function show(Announcement $announcement)
    {
        return $announcement;
    }

    public function update(Request $request, Announcement $announcement)
    {
        $validated = $request->validate([
            'title' => 'required',
            'content' => 'required',
            'is_active' => 'boolean',
        ]);

        $announcement->update($validated);
        return $announcement;
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();
        return response()->noContent();
    }
}
