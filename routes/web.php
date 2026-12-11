<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TracerStudyController;
use App\Models\Activity;
use App\Models\TracerStudy;
use App\Models\User;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return match (auth()->user()->role) {
        'admin' => redirect()->route('admin.dashboard'),
        'mahasiswa' => redirect()->route('mahasiswa.dashboard'),
        'alumni' => redirect()->route('alumni.dashboard'),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        $totalMahasiswa = User::where('role', 'mahasiswa')->count();
        $pendingActivities = Activity::where('status', 'pending')->count();
        $totalAlumni = User::where('role', 'alumni')->count();
        $totalTracer = TracerStudy::count();

        return view('admin.dashboard', compact('totalMahasiswa', 'pendingActivities', 'totalAlumni', 'totalTracer'));
    })->name('admin.dashboard');

    Route::get('/admin/activities', [ActivityController::class, 'adminIndex'])->name('admin.activities.index');
    Route::patch('/admin/activities/{activity}/verify', [ActivityController::class, 'verify'])->name('admin.activities.verify');

    Route::get('/admin/tracer-study', [TracerStudyController::class, 'adminIndex'])->name('admin.tracer.index');
});

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/mahasiswa/dashboard', function () {
        $userId = auth()->id();
        $totalActivities = Activity::where('user_id', $userId)->count();
        $approvedActivities = Activity::where('user_id', $userId)->where('status', 'approved')->count();
        $pendingActivities = Activity::where('user_id', $userId)->where('status', 'pending')->count();
        $totalPoints = Activity::where('user_id', $userId)->where('status', 'approved')->sum('points');

        return view('mahasiswa.dashboard', compact('totalActivities', 'approvedActivities', 'pendingActivities', 'totalPoints'));
    })->name('mahasiswa.dashboard');

    Route::get('/mahasiswa/activities', [ActivityController::class, 'index'])->name('mahasiswa.activities.index');
    Route::post('/mahasiswa/activities', [ActivityController::class, 'store'])->name('mahasiswa.activities.store');
    Route::get('/mahasiswa/activities/{activity}/edit', [ActivityController::class, 'edit'])->name('mahasiswa.activities.edit');
    Route::put('/mahasiswa/activities/{activity}', [ActivityController::class, 'update'])->name('mahasiswa.activities.update');
    Route::delete('/mahasiswa/activities/{activity}', [ActivityController::class, 'destroy'])->name('mahasiswa.activities.destroy');
});

Route::middleware(['auth', 'role:alumni'])->group(function () {
    Route::get('/alumni/dashboard', function () {
        $tracer = TracerStudy::where('user_id', auth()->id())->first();

        return view('alumni.dashboard', compact('tracer'));
    })->name('alumni.dashboard');

    Route::get('/alumni/tracer-study', [TracerStudyController::class, 'edit'])->name('alumni.tracer.edit');
    Route::post('/alumni/tracer-study', [TracerStudyController::class, 'storeOrUpdate'])->name('alumni.tracer.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
