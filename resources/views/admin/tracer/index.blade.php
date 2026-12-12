<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    ADMIN PRODI // PEMETAAN LULUSAN
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    REKAP DATA TRACER STUDY ALUMNI
                </h2>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="brutal-btn bg-white text-black px-4 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto">
                <span>← KEMBALI KE DASHBOARD</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Tabel Sebaran Alumni -->
            <div class="brutal-box-lg bg-white overflow-hidden">
                <div class="bg-[#7C3AED] text-white px-6 py-4 border-b-2 border-black flex flex-wrap items-center justify-between gap-2">
                    <h3 class="font-display text-lg sm:text-xl uppercase tracking-tight">
                        DAFTAR SEBARAN ALUMNI
                    </h3>
                    <span class="bg-[#A3E635] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                        {{ $tracers->count() }} RESPONDEN
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#F7F796] border-b-2 border-black font-mono-code text-xs font-extrabold uppercase text-black">
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">NAMA ALUMNI</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">TAHUN LULUS</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">STATUS</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">INSTANSI / PERUSAHAAN</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">JABATAN</th>
                                <th class="px-5 py-3.5 text-left">KESESUAIAN BIDANG</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-black">
                            @forelse ($tracers as $item)
                                <tr class="hover:bg-zinc-50 transition">
                                    <!-- Nama Alumni -->
                                    <td class="px-5 py-4 border-r-2 border-black">
                                        <div class="font-bold text-black text-base">{{ $item->user->name }}</div>
                                    </td>

                                    <!-- Tahun Lulus -->
                                    <td class="px-5 py-4 border-r-2 border-black font-mono-code text-xs font-extrabold text-black">
                                        {{ $item->graduation_year }}
                                    </td>

                                    <!-- Status -->
                                    <td class="px-5 py-4 border-r-2 border-black">
                                        <span class="inline-block bg-[#A3E635] text-black border-2 border-black px-2.5 py-1 font-mono-code text-[11px] font-extrabold uppercase">
                                            {{ $item->status }}
                                        </span>
                                    </td>

                                    <!-- Instansi / Perusahaan -->
                                    <td class="px-5 py-4 border-r-2 border-black font-medium text-black">
                                        {{ $item->company_name ?: '-' }}
                                    </td>

                                    <!-- Jabatan -->
                                    <td class="px-5 py-4 border-r-2 border-black font-medium text-black">
                                        {{ $item->position ?: '-' }}
                                    </td>

                                    <!-- Kesesuaian Bidang -->
                                    <td class="px-5 py-4">
                                        @if($item->relevance)
                                            <span class="inline-block bg-[#F7F796] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                                                {{ $item->relevance }}
                                            </span>
                                        @else
                                            <span class="font-mono-code text-xs text-zinc-400">-</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-6 py-12 text-center">
                                        <p class="font-display text-base uppercase text-black">BELUM ADA DATA TRACER STUDY</p>
                                        <p class="mt-1 font-mono-code text-xs text-zinc-600">Data sebaran karier akan otomatis tampil setelah alumni mengisi formulir Tracer Study.</p>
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