<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Rekap Data Tracer Study Alumni
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm overflow-x-auto">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Daftar Sebaran Alumni ({{ $tracers->count() }} Responden)</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Nama Alumni</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Tahun Lulus</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Instansi / Perusahaan</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Jabatan</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kesesuaian Bidang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($tracers as $item)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $item->user->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $item->graduation_year }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800">{{ $item->status }}</span>
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->company_name ?: '-' }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $item->position ?: '-' }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $item->relevance ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada alumni yang mengisi Tracer Study.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>