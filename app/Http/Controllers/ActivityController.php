<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ActivityController extends Controller
{
    // === BAGIAN MAHASISWA ===
    public function index()
    {
        $activities = Activity::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('mahasiswa.activities.index', compact('activities'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Lomba / Prestasi,Organisasi,Seminar / Workshop,Pengabdian Masyarakat',
            'activity_date' => 'required|date',
            'description' => 'nullable|string',
            'attachment' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        if (! $request->hasFile('attachment')) {
            return back()
                ->withInput()
                ->withErrors(['attachment' => 'File tidak diterima server. Pastikan tag <form> di Blade memiliki atribut enctype="multipart/form-data".']);
        }

        $file = $request->file('attachment');

        if (! $file->isValid()) {
            return back()
                ->withInput()
                ->withErrors(['attachment' => 'Upload gagal: ' . $file->getErrorMessage()]);
        }

        $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $file->getClientOriginalName());
        $path = 'attachments/' . $filename;

        Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
        $validated['attachment'] = $path;
        $validated['user_id'] = auth()->id();

        Activity::create($validated);

        return redirect()->route('mahasiswa.activities.index')
            ->with('success', 'Pengajuan kegiatan beserta lampiran ACC berhasil dikirim!');
    }

    public function edit(Activity $activity)
    {
        abort_if($activity->user_id !== auth()->id() || $activity->status !== 'pending', 403);

        return view('mahasiswa.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        abort_if($activity->user_id !== auth()->id() || $activity->status !== 'pending', 403);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:Lomba / Prestasi,Organisasi,Seminar / Workshop,Pengabdian Masyarakat',
            'activity_date' => 'required|date',
            'description' => 'nullable|string',
            'attachment' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        unset($validated['attachment']);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');

            if (! $file->isValid()) {
                return back()
                    ->withInput()
                    ->withErrors(['attachment' => 'Upload gagal: ' . $file->getErrorMessage()]);
            }

            if ($activity->attachment) {
                Storage::disk('public')->delete($activity->attachment);
            }

            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9\.\-_]/', '_', $file->getClientOriginalName());
            $path = 'attachments/' . $filename;

            Storage::disk('public')->put($path, file_get_contents($file->getPathname()));
            $validated['attachment'] = $path;
        }

        $activity->update($validated);

        return redirect()->route('mahasiswa.activities.index')
            ->with('success', 'Data kegiatan berhasil diperbarui!');
    }

    public function destroy(Activity $activity)
    {
        abort_if($activity->user_id !== auth()->id() || $activity->status !== 'pending', 403);

        if ($activity->attachment) {
            Storage::disk('public')->delete($activity->attachment);
        }

        $activity->delete();

        return redirect()->route('mahasiswa.activities.index')
            ->with('success', 'Pengajuan kegiatan berhasil dihapus.');
    }

    // === BAGIAN ADMIN ===
    public function adminIndex()
    {
        $activities = Activity::with('user')
            ->latest()
            ->get();

        return view('admin.activities.index', compact('activities'));
    }

    public function verify(Request $request, Activity $activity)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $points = $request->status === 'approved'
            ? Activity::getPointsByCategory($activity->category)
            : 0;

        $activity->update([
            'status' => $request->status,
            'points' => $points,
        ]);

        return redirect()->route('admin.activities.index')
            ->with('success', 'Status pengajuan diperbarui & poin otomatis disesuaikan!');
    }
}