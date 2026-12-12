<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    MAHASISWA // FORM EDIT
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    EDIT PENGAJUAN KEGIATAN
                </h2>
            </div>

            <a href="{{ route('mahasiswa.activities.index') }}"
               class="brutal-btn bg-white text-black px-4 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto">
                <span>← KEMBALI KE DAFTAR</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="brutal-box-lg bg-white overflow-hidden">
                <!-- Strip Header Form -->
                <div class="bg-[#7C3AED] text-white px-6 py-4 border-b-2 border-black flex items-center justify-between">
                    <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                        FORMULIR PEMBARUAN BERKAS SKPI
                    </span>
                    <span class="bg-[#A3E635] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase">
                        MODE EDIT
                    </span>
                </div>

                <form action="{{ route('mahasiswa.activities.update', $activity) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
                    @csrf
                    @method('PUT')

                    <!-- Nama Kegiatan -->
                    <div>
                        <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                            NAMA KEGIATAN / PRESTASI <span class="text-[#FF7A9E]">*</span>
                        </label>
                        <input type="text" name="title" value="{{ old('title', $activity->title) }}" required
                               placeholder="Contoh: Juara 1 Hackathon Nasional 2026"
                               class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                        @error('title')
                            <p class="mt-1.5 font-mono-code text-xs font-bold text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori & Tanggal -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                KATEGORI KEGIATAN <span class="text-[#FF7A9E]">*</span>
                            </label>
                            <select name="category" required
                                    class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-bold text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                                @foreach(['Lomba / Prestasi', 'Organisasi', 'Pengabdian Masyarakat', 'Seminar / Workshop'] as $cat)
                                    <option value="{{ $cat }}" @selected(old('category', $activity->category) ===$cat)>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                                <p class="mt-1.5 font-mono-code text-xs font-bold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                TANGGAL PELAKSANAAN <span class="text-[#FF7A9E]">*</span>
                            </label>
                            <input type="date" name="activity_date" value="{{ old('activity_date', $activity->activity_date) }}" required
                                   class="w-full bg-white border-2 border-black px-4 py-3 font-mono-code text-sm font-bold text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                            @error('activity_date')
                                <p class="mt-1.5 font-mono-code text-xs font-bold text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Upload Lampiran -->
                    <div class="bg-zinc-100 border-2 border-black p-4">
                        <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                            GANTI LAMPIRAN ACC PRODI (OPSIONAL)
                        </label>
                        <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png"
                               class="block w-full font-mono-code text-xs text-black file:mr-4 file:py-2.5 file:px-4 file:border-2 file:border-black file:font-mono-code file:text-xs file:font-extrabold file:uppercase file:bg-[#F7F796] file:text-black hover:file:bg-[#A3E635] file:cursor-pointer">
                        <p class="mt-2 font-mono-code text-[11px] text-zinc-600">
                            Format: PDF, JPG, JPEG, atau PNG (Maks. 2MB). Kosongkan jika tidak ingin mengganti berkas lama.
                        </p>
                        @error('attachment')
                            <p class="mt-1