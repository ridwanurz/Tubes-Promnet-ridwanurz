<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    ADMIN PRODI // VALIDASI BERKAS
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    VERIFIKASI KEGIATAN MAHASISWA
                </h2>
            </div>

            <a href="{{ route('admin.dashboard') }}"
               class="brutal-btn bg-white text-black px-4 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto">
                <span>← KEMBALI KE DASHBOARD</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            @if (session('success'))
                <div class="brutal-box bg-[#A3E635] text-black px-5 py-4 flex items-center gap-3">
                    <span class="bg-black text-[#A3E635] px-2.5 py-1 font-mono-code text-xs font-extrabold uppercase">
                        TERUPDATE
                    </span>
                    <span class="font-mono-code text-xs sm:text-sm font-bold">
                        {{ session('success') }}
                    </span>
                </div>
            @endif

            <div class="brutal-box-lg bg-white overflow-hidden">
                <div class="bg-[#7C3AED] text-white px-6 py-4 border-b-2 border-black flex flex-wrap items-center justify-between gap-2">
                    <h3 class="font-display text-lg sm:text-xl uppercase tracking-tight">
                        DAFTAR PENGAJUAN MAHASISWA
                    </h3>
                    <span class="bg-[#F7F796] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase">
                        TOTAL: {{ $activities->count() }} PENGAJUAN
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse text-sm">
                        <thead>
                            <tr class="bg-[#F7F796] border-b-2 border-black font-mono-code text-xs font-extrabold uppercase text-black">
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">MAHASISWA</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">KEGIATAN</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">LAMPIRAN ACC</th>
                                <th class="px-5 py-3.5 text-left border-r-2 border-black">STATUS & POIN</th>
                                <th class="px-5 py-3.5 text-right">VERIFIKASI</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-black">
                            @forelse ($activities as $activity)
                                <tr class="hover:bg-zinc-50 transition">
                                    <td class="px-5 py-4 border-r-2 border-black">
                                        <div class="font-bold text-black text-base">{{ $activity->user->name }}</div>
                                        <span class="inline-block mt-1 bg-zinc-200 border border-black px-2 py-0.5 font-mono-code text-[10px] font-bold uppercase text-black">
                                            MAHASISWA
                                        </span>
                                    </td>

                                    <td class="px-5 py-4 border-r-2 border-black">
                                        <div class="font-bold text-black text-base">{{ $activity->title }}</div>
                                        <p class="mt-1 font-mono-code text-xs text-zinc-600">
                                            {{ $activity->category }} • {{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4 border-r-2 border-black">
                                        @if ($activity->attachment)
                                            <a href="{{ asset('storage/' . $activity->attachment) }}" target="_blank"
                                               class="brutal-btn bg-white text-black px-3 py-1.5 font-mono-code text-[11px] font-extrabold uppercase inline-block">
                                                CEK LAMPIRAN ↗
                                            </a>
                                        @else
                                            <span class="font-mono-code text-xs text-zinc-400">TIDAK ADA</span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4 border-r-2 border-black">
                                        @if ($activity->status === 'approved')
                                            <span class="inline-block bg-[#A3E635] text-black border-2 border-black px-2.5 py-1 font-mono-code text-[11px] font-extrabold uppercase">
                                                DISETUJUI (+{{ $activity->points }} POIN)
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

                                    <td class="px-5 py-4 text-right">
                                        <div class="inline-flex items-center justify-end gap-2">
                                            <form action="{{ route('admin.activities.verify', $activity) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="approved">
                                                <button type="submit"
                                                        class="brutal-btn bg-[#A3E635] hover:bg-[#93d626] text-black px-3.5 py-1.5 font-mono-code text-[11px] font-extrabold uppercase cursor-pointer">
                                                    ✓ SETUJUI
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.activities.verify', $activity) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="rejected">
                                                <button type="submit"
                                                        class="brutal-btn bg-[#FF7A9E] hover:bg-[#f8628b] text-black px-3.5 py-1.5 font-mono-code text-[11px] font-extrabold uppercase cursor-pointer">
                                                    ✕ TOLAK
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="px-6 py-12 text-center">
                                        <p class="font-display text-base uppercase text-black">BELUM ADA PENGAJUAN KEGIATAN</p>
                                        <p class="mt-1 font-mono-code text-xs text-zinc-600">Daftar pengajuan poin SKPI dari mahasiswa akan muncul di sini.</p>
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