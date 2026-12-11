<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Formulir Tracer Study Alumni
            </h2>
            <a href="{{ route('alumni.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 rounded-lg shadow-sm">
                <p class="text-sm text-gray-600 mb-6">Lengkapi data riwayat karier atau studi lanjut Anda setelah lulus untuk mendukung pemetaan alumni program studi.</p>

                <form action="{{ route('alumni.tracer.store') }}" method="POST" class="space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tahun Lulus</label>
                            <input type="number" name="graduation_year" min="2000" max="{{ date('Y') }}"
                                value="{{ old('graduation_year', $tracer->graduation_year ?? date('Y')) }}" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Status Aktivitas Saat Ini</label>
                            <select name="status" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach(['Bekerja', 'Wirausaha', 'Studi Lanjut', 'Mencari Kerja'] as $st)
                                    <option value="{{ $st }}" @selected(old('status', $tracer->status ?? '') === $st)>{{ $st }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Perusahaan / Usaha / Kampus</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $tracer->company_name ?? '') }}"
                                placeholder="Kosongkan jika masih mencari kerja"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jabatan / Posisi / Jenjang Studi</label>
                            <input type="text" name="position" value="{{ old('position', $tracer->position ?? '') }}"
                                placeholder="Contoh: Backend Developer / S2 Informatika"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Kesesuaian Bidang Pekerjaan dengan Program Studi</label>
                        <select name="relevance"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option value="">-- Pilih Tingkat Kesesuaian --</option>
                            @foreach(['Sangat Sesuai', 'Sesuai', 'Kurang Sesuai', 'Tidak Sesuai'] as $rel)
                                <option value="{{ $rel }}" @selected(old('relevance', $tracer->relevance ?? '') === $rel)>{{ $rel }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="px-5 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                            Simpan Data Tracer Study
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>