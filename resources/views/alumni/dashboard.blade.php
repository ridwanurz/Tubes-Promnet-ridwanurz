<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    PANEL // ALUMNI
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    DASHBOARD ALUMNI GRID
                </h2>
            </div>

            <a href="{{ route('alumni.tracer.edit') }}"
               class="brutal-btn bg-[#7C3AED] hover:bg-[#6D28D9] text-white px-5 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto">
                <span>{{ $tracer ? 'PERBARUI TRACER STUDY' : '+ ISI TRACER STUDY' }}</span>
                <span>↗</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Alert Sukses -->
            @if (session('success'))
                <div class="brutal-box bg-[#A3E635] text-black px-5 py-4 flex items-center gap-3">
                    <span class="bg-black text-[#A3E635] px-2.5 py-1 font-mono-code text-xs font-extrabold uppercase">
                        TERSIMPAN
                    </span>
                    <span class="font-mono-code text-xs sm:text-sm font-bold">
                        {{ session('success') }}
                    </span>
                </div>
            @endif

            <!-- Banner Sambutan Alumni -->
            <div class="brutal-box-lg bg-white overflow-hidden grid grid-cols-1 lg:grid-cols-12">
                <div class="lg:col-span-8 p-6 sm:p-8 flex flex-col justify-between border-b-2 lg:border-b-0 lg:border-r-2 border-black">
                    <div>
                        <div class="flex flex-wrap items-center gap-2 mb-3">
                            <span class="bg-[#A3E635] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                                ROLE: ALUMNI
                            </span>
                            <span class="{{ $tracer ? 'bg-[#A3E635]' : 'bg-[#F7F796]' }} text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                                {{ $tracer ? 'DATA LENGKAP' : 'PERLU PENGISIAN' }}
                            </span>
                        </div>

                        <h3 class="font-display text-2xl sm:text-3xl uppercase text-black">
                            SELAMAT DATANG KEMBALI, {{ auth()->user()->name }}!
                        </h3>
                        <p class="mt-2 text-sm sm:text-base text-zinc-700 leading-relaxed max-w-2xl">
                            Kontribusi data karier dan studi lanjut Anda sangat berarti untuk pemetaan lulusan serta peningkatan akreditasi program studi.
                        </p>
                    </div>

                    <div class="mt-6 pt-4 border-t-2 border-black flex flex-wrap items-center gap-3">
                        <a href="{{ route('alumni.tracer.edit') }}"
                           class="brutal-btn bg-[#A3E635] text-black px-4 py-2 font-mono-code text-xs font-extrabold uppercase">
                            {{ $tracer ? 'EDIT DATA TRACER →' : 'MULAI ISI TRACER →' }}
                        </a>
                        <a href="{{ route('profile.edit') }}"
                           class="brutal-btn bg-white text-black px-4 py-2 font-mono-code text-xs font-extrabold uppercase">
                            EDIT PROFIL AKUN
                        </a>
                    </div>
                </div>

                <!-- Panel Kanan Dekoratif -->
                <div class="lg:col-span-4 bg-[#7C3AED] p-6 sm:p-8 text-white flex flex-col justify-between">
                    <div class="font-mono-code text-xs uppercase tracking-wider text-purple-200">
                        STATUS PARTISIPASI
                    </div>
                    <div class="my-4">
                        <div class="font-display text-3xl sm:text-4xl {{ $tracer ? 'text-[#A3E635]' : 'text-[#F7F796]' }} uppercase">
                            {{ $tracer ? 'TERDATA' : 'BELUM DIISI' }}
                        </div>
                        <p class="font-mono-code text-xs mt-1 text-purple-100">
                            {{ $tracer ? 'TAHUN LULUS ' . $tracer->graduation_year : 'SILAKAN LENGKAPI FORMULIR' }}
                        </p>
                    </div>
                    <div class="border-t border-white/25 pt-3 font-mono-code text-[11px] text-purple-200">
                        > Data Anda dapat diperbarui kapan saja apabila terjadi perubahan karier.
                    </div>
                </div>
            </div>

            <!-- 3 Kartu Ringkasan Tracer Study -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Status Tracer Study -->
                <div class="brutal-box {{ $tracer ? 'bg-[#A3E635]' : 'bg-[#F7F796]' }} text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                            STATUS TRACER STUDY
                        </span>
                        <span class="bg-black text-white px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            01
                        </span>
                    </div>
                    <div class="mt-4 font-display text-2xl sm:text-3xl uppercase text-black">
                        {{ $tracer ? 'SUDAH MENGISI' : 'BELUM DIISI' }}
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-extrabold uppercase">
                        {{ $tracer ? 'TERIMA KASIH ATAS PARTISIPASINYA' : 'KLIK TOMBOL DI ATAS UNTUK MENGISI' }}
                    </div>
                </div>

                <!-- Status Karier -->
                <div class="brutal-box bg-white text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider text-zinc-600">
                            STATUS KARIER
                        </span>
                        <span class="bg-black text-white px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            02
                        </span>
                    </div>
                    <div class="mt-4 font-display text-2xl sm:text-3xl uppercase text-[#7C3AED]">
                        {{ $tracer->status ?? '-' }}
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-bold uppercase text-zinc-700">
                        AKTIVITAS SAAT INI
                    </div>
                </div>

                <!-- Instansi / Perusahaan -->
                <div class="brutal-box bg-white text-black p-6 flex flex-col justify-between">
                    <div class="flex items-center justify-between">
                        <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider text-zinc-600">
                            INSTANSI / PERUSAHAAN
                        </span>
                        <span class="bg-black text-white px-2 py-0.5 font-mono-code text-[10px] font-bold">
                            03
                        </span>
                    </div>
                    <div class="mt-4 font-display text-2xl sm:text-3xl uppercase text-black break-words">
                        {{ $tracer->company_name ?? '-' }}
                    </div>
                    <div class="mt-3 pt-2 border-t-2 border-black font-mono-code text-[11px] font-bold uppercase text-zinc-700">
                        {{ $tracer->position ?? 'TEMPAT BEKERJA / STUDI' }}
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>