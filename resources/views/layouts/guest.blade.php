<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>GRID — Portal Autentikasi</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-grid-pattern text-black antialiased selection:bg-[#A3E635] selection:text-black">
        <div class="min-h-screen flex flex-col justify-center items-center p-4 sm:p-6">
            <div class="w-full max-w-4xl brutal-box-lg bg-white overflow-hidden grid grid-cols-1 md:grid-cols-2">
                
                <!-- Panel Kiri: Ungu Electric Violet -->
                <div class="bg-[#7C3AED] p-8 sm:p-10 text-white border-b-2 md:border-b-0 md:border-r-2 border-black flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between">
                            <a href="{{ url('/') }}" class="bg-[#A3E635] text-black border-2 border-black px-3.5 py-1.5 font-display text-lg uppercase">
                                GRID
                            </a>
                            <span class="bg-white text-black border-2 border-black px-2.5 py-1 font-mono-code text-[11px] font-bold uppercase">
                                AUTH // PORTAL
                            </span>
                        </div>

                        <h2 class="mt-8 font-display text-2xl sm:text-3xl uppercase leading-tight">
                            GRID // PORTAL KEMAHASISWAAN & ALUMNI
                        </h2>
                        <p class="mt-4 text-sm text-purple-100 leading-relaxed">
                            Gerbang akses tunggal untuk pengajuan poin SKPI, validasi berkas akademik, dan pemetaan alumni.
                        </p>
                    </div>

                    <div class="mt-10 pt-6 border-t-2 border-black space-y-2.5">
                        <p class="font-mono-code text-[11px] font-bold uppercase tracking-wider">HAK AKSES TERSEDIA:</p>
                        
                        <div class="brutal-box bg-[#A3E635] text-black px-3.5 py-2 flex justify-between items-center font-mono-code text-xs font-bold">
                            <span>[01] MAHASISWA</span>
                            <span>SKPI & PRESTASI</span>
                        </div>

                        <div class="brutal-box bg-white text-black px-3.5 py-2 flex justify-between items-center font-mono-code text-xs font-bold">
                            <span>[02] ALUMNI</span>
                            <span>TRACER STUDY</span>
                        </div>

                        <div class="brutal-box bg-[#FF7A9E] text-black px-3.5 py-2 flex justify-between items-center font-mono-code text-xs font-bold">
                            <span>[03] ADMIN</span>
                            <span>VERIFIKASI PRODI</span>
                        </div>
                    </div>
                </div>

                <!-- Panel Kanan: Form Autentikasi -->
                <div class="bg-white p-8 sm:p-10 flex flex-col justify-center">
                    <div class="mb-6">
                        <a href="{{ url('/') }}" class="font-mono-code text-xs font-bold uppercase text-zinc-700 hover:text-[#7C3AED] transition">
                            ← KEMBALI KE BERANDA
                        </a>
                    </div>

                    {{ $slot }}
                </div>

            </div>
        </div>
    </body>
</html>