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