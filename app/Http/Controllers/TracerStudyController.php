<?php

namespace App\Http\Controllers;

use App\Models\TracerStudy;
use Illuminate\Http\Request;

class TracerStudyController extends Controller
{
    // === BAGIAN ALUMNI ===
    public function edit()
    {
        $tracer = TracerStudy::where('user_id', auth()->id())->first();

        return view('alumni.tracer.edit', compact('tracer'));
    }

    public function storeOrUpdate(Request $request)
    {
        $validated = $request->validate([
            'graduation_year' => 'required|integer|min:2000|max:' . date('Y'),
            'status' => 'required|in:Bekerja,Wirausaha,Studi Lanjut,Mencari Kerja',
            'company_name' => 'nullable|string|max:255',
            'position' => 'nullable|string|max:255',
            'relevance' => 'nullable|in:Sangat Sesuai,Sesuai,Kurang Sesuai,Tidak Sesuai',
        ]);

        TracerStudy::updateOrCreate(
            ['user_id' => auth()->id()],
            $validated
        );

        return redirect()->route('alumni.dashboard')
            ->with('success', 'Data Tracer Study berhasil disimpan!');
    }

    // === BAGIAN ADMIN ===
    public function adminIndex()
    {
        $tracers = TracerStudy::with('user')->latest()->get();

        return view('admin.tracer.index', compact('tracers'));
    }
}