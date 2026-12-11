<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Alumni SIKMA
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900">Selamat datang kembali, {{ auth()->user()->name }}!</h3>
                <p class="text-sm text-gray-600 mt-1">Anda masuk sebagai <span class="px-2 py-0.5 text-xs font-semibold rounded bg-emerald-100 text-emerald-800 uppercase">Alumni</span>. Perbarui data tracer study karier Anda dan bagikan informasi lowongan kerja untuk adik tingkat.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-emerald-500">
                    <div class="text-sm font-medium text-gray-500">Status Tracer Study</div>
                    <div class="mt-2 text-xl font-bold text-amber-600">Belum Diisi</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-indigo-500">
                    <div class="text-sm font-medium text-gray-500">Lowongan Kerja Dibagikan</div>
                    <div class="mt-2 text-3xl font-bold text-gray-900">0</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>