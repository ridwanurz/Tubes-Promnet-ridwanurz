<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    ALUMNI // PEMETAAN KARIER
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    FORMULIR TRACER STUDY ALUMNI
                </h2>
            </div>

            <a href="{{ route('alumni.dashboard') }}"
               class="brutal-btn bg-white text-black px-4 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto">
                <span>← KEMBALI KE DASHBOARD</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="brutal-box-lg bg-white overflow-hidden">
                <!-- Strip Header Form -->
                <div class="bg-[#7C3AED] text-white px-6 py-4 border-b-2 border-black flex flex-wrap items-center justify-between gap-2">
                    <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                        DATA RIWAYAT KARIER & STUDI LANJUT
                    </span>
                    <span class="bg-[#A3E635] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase">
                        TRACER STUDY
                    </span>
                </div>

                <div class="p-6 sm:p-8">
                    <!-- Info Box -->
                    <div class="bg-[#F7F796] border-2 border-black p-4 mb-6 font-mono-code text-xs font-bold text-black leading-relaxed">
                        > Lengkapi data riwayat karier atau studi lanjut Anda setelah lulus untuk mendukung pemetaan alumni program studi.
                    </div>

                    <form action="{{ route('alumni.tracer.store') }}" method="POST" class="space-y-6">
                        @csrf

                        <!-- Tahun Lulus & Status Aktivitas -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                    TAHUN LULUS <span class="text-[#FF7A9E]">*</span>
                                </label>
                                <input type="number" name="graduation_year" min="2000" max="{{ date('Y') }}"
                                       value="{{ old('graduation_year', $tracer->graduation_year ?? date('Y')) }}" required
                                       class="w-full bg-white border-2 border-black px-4 py-3 font-mono-code text-sm font-bold text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                                @error('graduation_year')
                                    <p class="mt-1.5 font-mono-code text-xs font-bold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                    STATUS AKTIVITAS SAAT INI <span class="text-[#FF7A9E]">*</span>
                                </label>
                                <select name="status" required
                                        class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-bold text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                                    @foreach(['Bekerja', 'Wirausaha', 'Studi Lanjut', 'Mencari Kerja'] as $st)
                                        <option value="{{ $st }}" @selected(old('status', $tracer->status ?? '') === $st)>
                                            {{ $st }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('status')
                                    <p class="mt-1.5 font-mono-code text-xs font-bold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Nama Perusahaan & Jabatan -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                    NAMA PERUSAHAAN / USAHA / KAMPUS
                                </label>
                                <input type="text" name="company_name" value="{{ old('company_name', $tracer->company_name ?? '') }}"
                                       placeholder="Kosongkan jika masih mencari kerja"
                                       class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                                @error('company_name')
                                    <p class="mt-1.5 font-mono-code text-xs font-bold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                    JABATAN / POSISI / JENJANG STUDI
                                </label>
                                <input type="text" name="position" value="{{ old('position', $tracer->position ?? '') }}"
                                       placeholder="Contoh: Backend Developer / S2 Informatika"
                                       class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                                @error('position')
                                    <p class="mt-1.5 font-mono-code text-xs font-bold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <!-- Kesesuaian Bidang Pekerjaan -->
                        <div>
                            <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                KESESUAIAN BIDANG PEKERJAAN DENGAN PROGRAM STUDI
                            </label>
                            <select name="relevance"
                                    class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-bold text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                                <option value="">-- Pilih Tingkat Kesesuaian --</option>
                                @foreach(['Sangat Sesuai', 'Sesuai', 'Kurang Sesuai', 'Tidak Sesuai'] as $rel)
                                    <option value="{{ $rel }}" @selected(old('relevance', $tracer->relevance ?? '') === $rel)>
                                        {{ $rel }}
                                    </option>
                                @endforeach
                            </select>
                            @error('relevance')
                                <p class="mt-1.5 font-mono-code text-xs font-bold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Tombol Simpan -->
                        <div class="pt-4 border-t-2 border-black flex flex-wrap items-center justify-end gap-3">
                            <a href="{{ route('alumni.dashboard') }}"
                               class="brutal-btn bg-white text-black px-5 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider">
                                BATAL
                            </a>
                            <button type="submit"
                                    class="brutal-btn bg-[#A3E635] hover:bg-[#93d626] text-black px-6 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                                SIMPAN DATA TRACER STUDY →
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>