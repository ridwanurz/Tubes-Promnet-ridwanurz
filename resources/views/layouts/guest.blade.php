<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIKMA') }} - Portal Akademik</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-slate-900 antialiased bg-slate-100">
        <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
            <div class="w-full max-w-4xl bg-white rounded-2xl shadow-lg border border-slate-200 overflow-hidden grid grid-cols-1 md:grid-cols-2">
                
                <!-- Panel Kiri: Identitas Kampus & SIKMA -->
                <div class="hidden md:flex flex-col justify-between bg-gradient-to-br from-blue-700 via-blue-800 to-slate-900 p-10 text-white">
                    <div>
                        <a href="{{ url('/') }}" class="inline-flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-white/15 border border-white/25 flex items-center justify-center font-extrabold text-xl">
                                S
                            </div>
                            <span class="font-bold text-xl tracking-tight">SIKMA</span>
                        </a>
                        <h2 class="mt-10 text-2xl font-bold leading-snug">
                            Sistem Informasi Kemahasiswaan & Alumni
                        </h2>
                        <p class="mt-3 text-sm text-blue-100 leading-relaxed">
                            Satu portal terpadu untuk pencatatan portofolio prestasi, verifikasi poin SKPI prodi, dan pemetaan Tracer Study lulusan.
                        </p>
                    </div>

                    <div class="space-y-2 text-xs text-blue-200 border-t border-white/15 pt-6">
                        <p class="font-semibold text-white">Akses Multi-Peran:</p>
                        <p>• Mahasiswa — Pengajuan Kegiatan & Poin</p>
                        <p>• Alumni — Pembaruan Tracer Study</p>
                        <p>• Admin — Verifikasi Berkas & Rekap</p>
                    </div>
                </div>

                <!-- Panel Kanan: Form Autentikasi -->
                <div class="p-8 sm:p-10 flex flex-col justify-center">
                    <div class="md:hidden mb-6 flex items-center justify-between">
                        <a href="{{ url('/') }}" class="flex items-center space-x-2">
                            <div class="w-8 h-8 rounded-lg bg-blue-700 text-white font-bold flex items-center justify-center">S</div>
                            <span class="font-bold text-lg text-slate-900">SIKMA</span>
                        </a>
                        <a href="{{ url('/') }}" class="text-xs text-blue-700 hover:underline">← Beranda</a>
                    </div>

                    <div class="hidden md:flex justify-end mb-4">
                        <a href="{{ url('/') }}" class="text-xs font-medium text-slate-500 hover:text-blue-700 transition">
                            ← Kembali ke Beranda
                        </a>
                    </div>

                    {{ $slot }}
                </div>

            </div>
        </div>
    </body>
</html>