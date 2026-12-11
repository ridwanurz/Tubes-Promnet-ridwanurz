<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Dashboard Alumni SIKMA
            </h2>
            <a href="{{ route('alumni.tracer.edit') }}" class="px-4 py-2 bg-indigo-600 text-white text-sm font-semibold rounded-md hover:bg-indigo-700">
                {{ $tracer ? 'Perbarui Tracer Study' : 'Isi Tracer Study' }}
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

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold text-gray-900">Selamat datang kembali, {{ auth()->user()->name }}!</h3>
                <p class="text-sm text-gray-600 mt-1">Anda masuk sebagai <span class="px-2 py-0.5 text-xs font-semibold rounded bg-emerald-100 text-emerald-800 uppercase">Alumni</span>. Lengkapi data Tracer Study untuk membantu akreditasi program studi.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 {{ $tracer ? 'border-emerald-500' : 'border-amber-500' }}">
                    <div class="text-sm font-medium text-gray-500">Status Tracer Study</div>
                    <div class="mt-2 text-2xl font-bold {{ $tracer ? 'text-emerald-600' : 'text-amber-600' }}">
                        {{ $tracer ? 'Sudah Mengisi' : 'Belum Diisi' }}
                    </div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-indigo-500">
                    <div class="text-sm font-medium text-gray-500">Status Karier</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900">{{ $tracer->status ?? '-' }}</div>
                </div>
                <div class="bg-white p-6 rounded-lg shadow-sm border-l-4 border-blue-500">
                    <div class="text-sm font-medium text-gray-500">Instansi / Perusahaan</div>
                    <div class="mt-2 text-2xl font-bold text-gray-900">{{ $tracer->company_name ?? '-' }}</div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>