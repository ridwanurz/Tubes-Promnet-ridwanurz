<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Verifikasi Kegiatan Mahasiswa
            </h2>
            <a href="{{ route('admin.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
                ← Kembali ke Dashboard
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('success'))
                <div class="bg-emerald-100 border border-emerald-400 text-emerald-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm overflow-x-auto">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Daftar Pengajuan Mahasiswa</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Mahasiswa</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kegiatan</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Lampiran ACC</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Status & Poin</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($activities as $activity)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $activity->user->name }}</td>
                                <td class="px-4 py-3 text-gray-900">
                                    {{ $activity->title }}
                                    <p class="text-xs text-gray-500">{{ $activity->category }} • {{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }}</p>
                                </td>
                                <td class="px-4 py-3">
                                    @if($activity->attachment)
                                        <a href="{{ asset('storage/' . $activity->attachment) }}" target="_blank" class="px-2.5 py-1 bg-indigo-50 text-indigo-700 rounded text-xs font-semibold hover:bg-indigo-100">Cek Lampiran</a>
                                    @else
                                        <span class="text-xs text-gray-400">Tidak ada</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($activity->status === 'approved')
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800">Disetujui (+{{ $activity->points }} Poin)</span>
                                    @elseif ($activity->status === 'rejected')
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-red-100 text-red-800">Ditolak</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-amber-100 text-amber-800">Pending</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    <form action="{{ route('admin.activities.verify', $activity) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="approved">
                                        <button type="submit" class="px-3 py-1 bg-emerald-600 text-white text-xs font-semibold rounded hover:bg-emerald-700">Setujui</button>
                                    </form>
                                    <form action="{{ route('admin.activities.verify', $activity) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="rejected">
                                        <button type="submit" class="px-3 py-1 bg-red-600 text-white text-xs font-semibold rounded hover:bg-red-700">Tolak</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-6 text-center text-gray-500">Belum ada pengajuan kegiatan dari mahasiswa.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>