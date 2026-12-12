<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    PANEL // MAHASISWA
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    DASHBOARD MAHASISWA GRID
                </h2>
            </div>

            <a href="{{ route('mahasiswa.activities.index') }}"
               class="brutal-btn bg-[#7C3AED] hover:bg-[#6D28D9] text-white px-5 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto">
                <span>+ AJUKAN KEGIATAN / PRESTASI</span>
                <span>↗</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Banner Sambutan Neo-Brutalist -->
            <div class="brutal-box-lg bg-white overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-8 p-6 sm:p-8 flex flex-col justify-between border-b-2 lg:border-b-0 lg:border-r-2 border-black">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="bg-[#A3E635] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                                STATUS: AKTIF
                            </span>
                            <span class="bg-[#F7F796] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                                ROLE: MAHASISWA
                            </span>
                        </div>

                        <h3 class="font-display text-2xl sm:text-3xl uppercase text-black">
                            HALO, {{ auth()->user()->name }}!
                        </h3>
                        <p class="mt-2 text-sm sm:text-base text-zinc-700 leading-relaxed max-w-2xl">
                            Kelola portofolio kegiatan, kompetisi, dan organisasi kamu di sini. Unggah bukti kegiatan beserta lampiran surat ACC prodi untuk mengklaim poin keaktifan SKPI.
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t-2 border-black flex flex-wrap items-center gap-3">
                        <a href="{{ route('mahasiswa.activities.index') }}"
                           class="brutal-btn bg-[#A3E635] text-black px-4 py-2 font-mono-code text-xs font-extrabold uppercase">
                            LIHAT DAFTAR KEGIATAN →
                        </a>
                        <a href="{{ route('profile.edit') }}"
                           class="brutal-btn bg-white text-black px-4 py-2 font-mono-code text-xs font-extrabold uppercase">
                            EDIT PROFIL
                        </a>
                    </div>
                </div>

                <!-- Panel Kanan Dekoratif Ungu -->
                <div class="lg:col-span-4 bg-[#7C3AED] p-6 sm:p-8 text-white flex flex-col justify-between">
                    <div class="font-mono-code text-xs uppercase tracking-wider text-purple-200">
                        SISTEM KREDIT KEAKTIFAN
                    </div>
                    <div class="my-4">
                        <div class="font-display text-4xl sm:text-5xl text-[#A3E635]">
                            {{ $totalPoints }} <span class="text-lg text-white">PTS</span>
                        </div>
                        <p class="font-mono-code text-xs mt-1 text-purple-100">
                            AKUMULASI POIN TERVERIFIKASI
                        </p>
                    </div>
                    <div class="border-t border-white/25 pt-3 font-mono-code text-[11px] text-purple-200">
                        > Poin otomatis bertambah setelah berkas berstatus DISETUJUI admin.
                    </div>
                </div>
            </div>

            <!-- 4 Kartu Statistik Utama -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Poin SKPI -->
                <div class="brutal-box bg-[#7C3AED] text-white p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider text-purple-200">
                            TOTAL POIN SKPI
                        </span>
                        <span class="bg-black text-[#A3E635] px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            01
                        </span>
                    </div>
                    <div class="mt-4 font-display text-4xl sm:text-5xl text-[#A3E635]">
                        {{ $totalPoints }}
                    </div>
                    <div class="mt-3 pt-2 border-t border-white/25 font-mono-code text-[11px] uppercase text-purple-100">
                        POIN RESMI TRANSKRIP
                    </div>
                </div>

                <!-- Total Kegiatan -->
                <div class="brutal-box bg-white text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider text-zinc-600">
                            TOTAL KEGIATAN
                        </span>
                        <span class="bg-black text-white px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            02
                        </span>
                    </div>
                    <div class="mt-4 font-display text-4xl sm:text-5xl text-black">
                        {{ $totalActivities }}
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-bold uppercase text-zinc-700">
                        SELURUH PENGAJUAN
                    </div>
                </div>

                <!-- Disetujui -->
                <div class="brutal-box bg-[#A3E635] text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                            DISETUJUI
                        </span>
                        <span class="bg-black text-[#A3E635] px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            03
                        </span>
                    </div>
                    <div class="mt-4 font-display text-4xl sm:text-5xl text-black">
                        {{ $approvedActivities }}
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-extrabold uppercase">
                        BERKAS ACC VALID
                    </div>
                </div>

                <!-- Pending -->
                <div class="brutal-box bg-[#F7F796] text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                            PENDING
                        </span>
                        <span class="bg-black text-[#F7F796] px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            04
                        </span>
                    </div>
                    <div class="mt-4 font-display text-4xl sm:text-5xl text-black">
                        {{ $pendingActivities }}
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-extrabold uppercase">
                        MENUNGGU VERIFIKASI
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>