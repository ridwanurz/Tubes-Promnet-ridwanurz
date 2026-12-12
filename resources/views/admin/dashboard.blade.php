<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    PANEL // ADMIN PRODI
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    DASHBOARD ADMIN GRID
                </h2>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <a href="{{ route('admin.activities.index') }}"
                   class="brutal-btn bg-[#7C3AED] hover:bg-[#6D28D9] text-white px-4 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2">
                    <span>VERIFIKASI KEGIATAN ({{ $pendingActivities }})</span>
                    <span>↗</span>
                </a>
                <a href="{{ route('admin.tracer.index') }}"
                   class="brutal-btn bg-[#A3E635] hover:bg-[#93d626] text-black px-4 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2">
                    <span>REKAP TRACER STUDY ({{ $totalTracer }})</span>
                    <span>↗</span>
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Banner Sambutan Admin -->
            <div class="brutal-box-lg bg-white overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-8 p-6 sm:p-8 flex flex-col justify-between border-b-2 lg:border-b-0 lg:border-r-2 border-black">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="bg-[#FF7A9E] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                                ROLE: ADMIN KEMAHASISWAAN
                            </span>
                            <span class="bg-[#F7F796] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                                HAK AKSES PENUH
                            </span>
                        </div>

                        <h3 class="font-display text-2xl sm:text-3xl uppercase text-black">
                            SELAMAT DATANG, {{ auth()->user()->name }}!
                        </h3>
                        <p class="mt-2 text-sm sm:text-base text-zinc-700 leading-relaxed max-w-2xl">
                            Kelola validasi lampiran ACC pengajuan poin SKPI mahasiswa serta pantau rekapitulasi data sebaran karier alumni dari satu pusat kendali.
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t-2 border-black flex flex-wrap items-center gap-3">
                        <a href="{{ route('admin.activities.index') }}"
                           class="brutal-btn bg-[#F7F796] text-black px-4 py-2 font-mono-code text-xs font-extrabold uppercase">
                            PROSES ANTRIAN SKPI →
                        </a>
                        <a href="{{ route('admin.tracer.index') }}"
                           class="brutal-btn bg-white text-black px-4 py-2 font-mono-code text-xs font-extrabold uppercase">
                            LIHAT DATA ALUMNI →
                        </a>
                    </div>
                </div>

                <!-- Panel Kanan Dekoratif -->
                <div class="lg:col-span-4 bg-[#7C3AED] p-6 sm:p-8 text-white flex flex-col justify-between">
                    <div class="font-mono-code text-xs uppercase tracking-wider text-purple-200">
                        ANTRIAN VALIDASI SAAT INI
                    </div>
                    <div class="my-4">
                        <div class="font-display text-4xl sm:text-5xl text-[#F7F796]">
                            {{ $pendingActivities }} <span class="text-lg text-white">BERKAS</span>
                        </div>
                        <p class="font-mono-code text-xs mt-1 text-purple-100">
                            MENUNGGU KEPUTUSAN ACC / TOLAK
                        </p>
                    </div>
                    <div class="border-t border-white/25 pt-3 font-mono-code text-[11px] text-purple-200">
                        > Pastikan nomor surat & lampiran kegiatan valid sebelum menyetujui poin.
                    </div>
                </div>
            </div>

            <!-- 3 Kartu Statistik Admin -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Total Mahasiswa Aktif -->
                <div class="brutal-box bg-white text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider text-zinc-600">
                            TOTAL MAHASISWA AKTIF
                        </span>
                        <span class="bg-black text-white px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            01
                        </span>
                    </div>
                    <div class="mt-4 font-display text-4xl sm:text-5xl text-[#7C3AED]">
                        {{ $totalMahasiswa }}
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-bold uppercase text-zinc-700">
                        AKUN MAHASISWA TERDAFTAR
                    </div>
                </div>

                <!-- Pengajuan Kegiatan Pending -->
                <div class="brutal-box bg-[#F7F796] text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                            PENGAJUAN KEGIATAN PENDING
                        </span>
                        <span class="bg-black text-[#F7F796] px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            02
                        </span>
                    </div>
                    <div class="mt-4 font-display text-4xl sm:text-5xl text-black">
                        {{ $pendingActivities }}
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-extrabold uppercase">
                        PERLU VERIFIKASI ADMIN
                    </div>
                </div>

                <!-- Alumni Mengisi Tracer Study -->
                <div class="brutal-box bg-[#A3E635] text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                            ALUMNI MENGISI TRACER STUDY
                        </span>
                        <span class="bg-black text-[#A3E635] px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            03
                        </span>
                    </div>
                    <div class="mt-4 font-display text-4xl sm:text-5xl text-black">
                        {{ $totalTracer }} <span class="text-2xl font-mono-code">/ {{ $totalAlumni }}</span>
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-extrabold uppercase">
                        TINGKAT PARTISIPASI ALUMNI
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>