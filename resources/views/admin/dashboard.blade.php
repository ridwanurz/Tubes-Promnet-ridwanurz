<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Admin SIKMA
            </h2>
            <div class="space-x-2">
                <a href="{{ route('admin.activities.index') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                    Verifikasi Kegiatan ({{ $pendingActivities }})
                </a>
                <a href="{{ route('admin.tracer.index') }}" class="px-4 py-2 bg-emerald-600 text-white text-sm font-semibold rounded-md hover:bg-emerald-700">
                    Rekap Tracer Study ({{ $totalTracer }})
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900">Selamat datang, {{ auth()->user()->name }}!</h3>
                <p class="text-sm text-gray-600 mt-1">Anda masuk sebagai <span class="px-2 py-0.5 text-xs font-semibold rounded bg-red-100 text-red-800 uppercase">Admin Kemahasiswaan</span>. Kelola verifikasi kegiatan mahasiswa dan rekap data alumni di sini.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-indigo-500">
                    <div class="text-sm font-medium text-gray-500">Total Mahasiswa Aktif</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalMahasiswa }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-amber-500">
                    <div class="text-sm font-medium text-gray-500">Pengajuan Kegiatan Pending</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $pendingActivities }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-emerald-500">
                    <div class="text-sm font-medium text-gray-500">Alumni Mengisi Tracer Study</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalTracer }} / {{ $totalAlumni }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>