<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    MAHASISWA // PORTOFOLIO SKPI
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    KEGIATAN & PRESTASI SAYA
                </h2>
            </div>

            <a href="{{ route('mahasiswa.dashboard') }}"
               class="brutal-btn bg-white text-black px-4 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto">
                <span>← KEMBALI KE DASHBOARD</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Alert Sukses -->
            @if (session('success'))
                <div class="brutal-box bg-[#A3E635] text-black px-5 py-4 flex items-center justify-between gap-4">
                    <div class="flex items-center gap-3">
                        <span class="bg-black text-[#A3E635] px-2.5 py-1 font-mono-code text-xs font-extrabold uppercase">
                            BERHASIL
                        </span>
                        <span class="font-mono-code text-xs sm:text-sm font-bold">
                            {{ session('success') }}
                        </span>
                    </div>
                </div>
            @endif

            <!-- Alert Error Validasi -->
            @if ($errors->any())
                <div class="brutal-box bg-[#FF7A9E] text-black px-5 py-4">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="bg-black text-[#FF7A9E] px-2.5 py-0.5 font-mono-code text-xs font-extrabold uppercase">
                            PERIKSA INPUT
                        </span>
                    </div>
                    <ul class="list-disc list-inside font-mono-code text-xs font-bold space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Card Form Pengajuan Baru -->
            <div class="brutal-box-lg bg-white overflow-hidden">
                <div class="bg-[#7C3AED] text-white px-6 py-4 border-b-2 border-black flex flex-wrap items-center justify-between gap-2">
                    <h3 class="font-display text-lg sm:text-xl uppercase tracking-tight">
                        AJUKAN KEGIATAN / PRESTASI BARU
                    </h3>
                    <span class="bg-[#F7F796] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                        FORM PENGAJUAN
                    </span>
                </div>

                <form action="{{ route('mahasiswa.activities.store') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div>
                            <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                NAMA KEGIATAN / PRESTASI <span class="text-[#FF7A9E]">*</span>
                            </label>
                            <input type="text" name="title" value="{{ old('title') }}" required
                                   placeholder="Contoh: Juara 1 Hackathon Nasional"
                                   class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                        </div>

                        <div>
                            <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                KATEGORI & BOBOT POIN <span class="text-[#FF7A9E]">*</span>
                            </label>
                            <select name="category" required
                                    class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-bold text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                                <option value="Lomba / Prestasi" @selected(old('category') === 'Lomba / Prestasi')>Lomba / Prestasi (30 Poin)</option>
                                <option value="Organisasi" @selected(old('category') === 'Organisasi')>Organisasi (20 Poin)</option>
                                <option value="Pengabdian Masyarakat" @selected(old('category') === 'Pengabdian Masyarakat')>Pengabdian Masyarakat (15 Poin)</option>
                                <option value="Seminar / Workshop" @selected(old('category') === 'Seminar / Workshop')>Seminar / Workshop (10 Poin)</option>
                            </select>
                        </div>

                        <div>
                            <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                TANGGAL PELAKSANAAN <span class="text-[#FF7A9E]">*</span>
                            </label>
                            <input type="date" name="activity_date" value="{{ old('activity_date') }}" required
                                   class="w-full bg-white border-2 border-black px-4 py-3 font-mono-code text-sm font-bold text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-zinc-100 border-2 border-black p-4">
                            <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                LAMPIRAN BUKTI / SURAT ACC PRODI <span class="text-[#FF7A9E]">*</span>
                            </label>
                            <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" required
                                   class="block w-full font-mono-code text-xs text-black file:mr-4 file:py-2 file:px-4 file:border-2 file:border-black file:font-mono-code file:text-xs file:font-extrabold file:uppercase file:bg-[#F7F796] file:text-black hover:file:bg-[#A3E635] file:cursor-pointer">
                            <p class="mt-2 font-mono-code text-[11px] text-zinc-600">
                                Format: PDF, JPG, JPEG, PNG (Maks. 2MB).
                            </p>
                        </div>

                        <div>
                            <label class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                                KETERANGAN SINGKAT
                            </label>
                            <input type="text" name="description" value="{{ old('description') }}"
                                   placeholder="Peran, penyelenggara, atau nomor surat ACC..."
                                   class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition">
                            <p class="mt-2 font-mono-code text-[11px] text-zinc-600">
                                Opsional: tambahkan detail penyelenggara atau nomor surat tugas/ACC.
                            </p>
                        </div>
                    </div>

                    <div class="pt-4 border-t-2 border-black flex justify-end">
                        <button type="submit"
                                class="brutal-btn bg-[#A3E635] hover:bg-[#93d626] text-black px-6 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                            + KIRIM PENGAJUAN →
                        </button>
                    </div>
                </form>
            </div>

            <!-- Tabel Riwayat Pengajuan -->
            <div class="brutal-box-lg bg-white overflow-hidden">
                <div class="bg-black text-white px-6 py-4 border-b-2 border-black flex flex-wrap items-center justify-between gap-2">
                    <h3 class="font-display text-lg sm:text-xl uppercase tracking-tight">
                        RIWAYAT PENGAJUAN SKPI
                    </h3>
                    <span class="bg-[#A3E635] text-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                        TOTAL: {{ $activities->count() }} BERKAS
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#F7F796] border-b-2 border-black font-mono-code text-xs font-extrabold uppercase text-black">
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">KEGIATAN</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">KATEGORI</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">LAMPIRAN ACC</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">STATUS</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">POIN</th>
                                <th class="px-5 py-3.5 text-right">AKSI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-black">
                            @forelse ($activities as $activity)
                                <tr class="hover:bg-zinc-50 transition">
                                    <td class="px-5 py-4 border-r-2 border-black">
                                        <div class="font-bold text-black text-base">{{ $activity->title }}</div>
                                        <p class="mt-1 font-mono-code text-xs text-zinc-600">
                                            {{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}
                                            {{ $activity->description ? ' • ' . $activity->description : '' }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 border-r-2 border-black font-mono-code text-xs font-bold text-black">
                                        {{ $activity->category }}
                                    </td>

                                    <td class="px-5 py-4 border-r-2 border-black">
                                        @if($activity->attachment)
                                            <a href="{{ asset('storage/' . $activity->attachment) }}" target="_blank"
                                               class="brutal-btn bg-white text-black px-3 py-1.5 font-mono-code text-[11px] font-extrabold uppercase inline-block">
                                                LIHAT BERKAS ↗
                                            </a>
                                        @else
                                            <span class="font-mono-code text-xs text-zinc-400">-</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 border-r-2 border-black">
                                        @if ($activity->status === 'approved')
                                            <span class="inline-block bg-[#A3E635] text-black border-2 border-black px-2.5 py-1 font-mono-code text-[11px] font-extrabold uppercase">
                                                DISETUJUI
                                            </span>
                                        @elseif ($activity->status === 'rejected')
                                            <span class="inline-block bg-[#FF7A9E] text-black border-2 border-black px-2.5 py-1 font-mono-code text-[11px] font-extrabold uppercase">
                                                DITOLAK
                                            </span>
                                        @else
                                            <span class="inline-block bg-[#F7F796] text-black border-2 border-black px-2.5 py-1 font-mono-code text-[11px] font-extrabold uppercase">
                                                PENDING
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 border-r-2 border-black font-display text-lg text-[#7C3AED]">
                                        +{{ $activity->points }}
                                    </td>

                                    <td class="px-5 py-4 text-right">
                                        @if ($activity->status === 'pending')
                                            <div class="inline-flex items-center justify-end gap-2">
                                                <a href="{{ route('mahasiswa.activities.edit', $activity) }}"
                                                   class="brutal-btn bg-[#F7F796] text-black px-3 py-1.5 font-mono-code text-[11px] font-extrabold uppercase">
                                                    EDIT
                                                </a>
                                                <form action="{{ route('mahasiswa.activities.destroy', $activity) }}" method="POST" class="inline"
                                                      onsubmit="return confirm('Hapus pengajuan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit"
                                                            class="brutal-btn bg-[#FF7A9E] text-black px-3 py-1.5 font-mono-code text-[11px] font-extrabold uppercase cursor-pointer">
                                                        HAPUS
                                                    </button>
                                                </form>
                                            </div>
                                        @else
                                            <span class="inline-block bg-zinc-200 text-zinc-600 border-2 border-zinc-400 px-2.5 py-1 font-mono-code text-[11px] font-bold uppercase">
                                                TERKUNCI
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <p class="font-display text-base uppercase text-black">BELUM ADA PENGAJUAN KEGIATAN</p>
                                        <p class="mt-1 font-mono-code text-xs text-zinc-600">Gunakan formulir di atas untuk mengunggah kegiatan & klaim poin SKPI pertamamu.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>