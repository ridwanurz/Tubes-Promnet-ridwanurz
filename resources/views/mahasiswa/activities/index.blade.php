<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Kegiatan & Prestasi Saya
            </h2>
            <a href="{{ route('mahasiswa.dashboard') }}" class="text-sm text-indigo-600 hover:text-indigo-900">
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

            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Ajukan Kegiatan / Prestasi Baru</h3>
                <form action="{{ route('mahasiswa.activities.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Nama Kegiatan / Prestasi</label>
                            <input type="text" name="title" required placeholder="Contoh: Juara 1 Hackathon Nasional"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Kategori & Bobot Poin</label>
                            <select name="category" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="Lomba / Prestasi">Lomba / Prestasi (30 Poin)</option>
                                <option value="Organisasi">Organisasi (20 Poin)</option>
                                <option value="Pengabdian Masyarakat">Pengabdian Masyarakat (15 Poin)</option>
                                <option value="Seminar / Workshop">Seminar / Workshop (10 Poin)</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Tanggal Pelaksanaan</label>
                            <input type="date" name="activity_date" required
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Lampiran Bukti / Surat ACC Prodi (PDF/JPG/PNG, Max 2MB)</label>
                            <input type="file" name="attachment" accept=".pdf,.jpg,.jpeg,.png" required
                                class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Keterangan Singkat</label>
                            <input type="text" name="description" placeholder="Peran, penyelenggara, atau nomor surat ACC..."
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                            class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                            Kirim Pengajuan
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-sm overflow-x-auto">
                <h3 class="text-lg font-bold text-gray-900 mb-4">Riwayat Pengajuan</h3>
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kegiatan</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Kategori</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Lampiran ACC</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Status</th>
                            <th class="px-4 py-3 text-left font-medium text-gray-500">Poin</th>
                            <th class="px-4 py-3 text-right font-medium text-gray-500">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse ($activities as $activity)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">
                                    {{ $activity->title }}
                                    <p class="text-xs text-gray-500 font-normal">{{ \Carbon\Carbon::parse($activity->activity_date)->format('d M Y') }} {{ $activity->description ? '• '.$activity->description : '' }}</p>
                                </td>
                                <td class="px-4 py-3 text-gray-600">{{ $activity->category }}</td>
                                <td class="px-4 py-3">
                                    @if($activity->attachment)
                                        <a href="{{ asset('storage/' . $activity->attachment) }}" target="_blank" class="text-indigo-600 hover:underline text-xs font-semibold">Lihat Berkas</a>
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($activity->status === 'approved')
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-emerald-100 text-emerald-800">Disetujui</span>
                                    @elseif ($activity->status === 'rejected')
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-red-100 text-red-800">Ditolak</span>
                                    @else
                                        <span class="px-2 py-1 text-xs font-semibold rounded bg-amber-100 text-amber-800">Pending</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-bold text-indigo-600">+{{ $activity->points }}</td>
                                <td class="px-4 py-3 text-right space-x-2">
                                    @if ($activity->status === 'pending')
                                        <a href="{{ route('mahasiswa.activities.edit', $activity) }}" class="text-indigo-600 hover:underline">Edit</a>
                                        <form action="{{ route('mahasiswa.activities.destroy', $activity) }}" method="POST" class="inline" onsubmit="return confirm('Hapus pengajuan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:underline">Hapus</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-gray-400">Terkunci</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-6 text-center text-gray-500">Belum ada pengajuan kegiatan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>