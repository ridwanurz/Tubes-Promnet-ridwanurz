<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Mahasiswa SIKMA
            </h2>
            <a href="{{ route('mahasiswa.activities.index') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                + Ajukan Kegiatan / Prestasi
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900">Halo, {{ auth()->user()->name }}!</h3>
                <p class="text-sm text-gray-600 mt-1">Anda masuk sebagai <span class="px-2 py-0.5 text-xs font-semibold rounded bg-blue-100 text-blue-800 uppercase">Mahasiswa</span>. Ajukan kegiatan beserta lampiran ACC prodi untuk mendapatkan poin keaktifan.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-indigo-500">
                    <div class="text-sm font-medium text-gray-500">Total Poin SKPI</div>
                    <div class="mt-2 text-3xl font-bold text-indigo-600">{{ $totalPoints }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
                    <div class="text-sm font-medium text-gray-500">Total Kegiatan</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $totalActivities }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-emerald-500">
                    <div class="text-sm font-medium text-gray-500">Disetujui</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $approvedActivities }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-amber-500">
                    <div class="text-sm font-medium text-gray-500">Pending</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">{{ $pendingActivities }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>