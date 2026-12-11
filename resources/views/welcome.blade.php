<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SIKMA - Sistem Informasi Kemahasiswaan & Alumni</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 text-slate-800 antialiased">

    <!-- 1. Navbar Sticky -->
    <nav class="sticky top-0 z-50 bg-white/95 backdrop-blur border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <a href="{{ url('/') }}" class="flex items-center space-x-3">
                <div class="w-9 h-9 rounded-lg bg-blue-700 text-white font-bold flex items-center justify-center text-lg shadow-sm">
                    S
                </div>
                <div>
                    <span class="font-bold text-lg text-slate-900 tracking-tight">SIKMA</span>
                    <span class="hidden sm:block text-[11px] text-slate-500 -mt-1">Sistem Informasi Kemahasiswaan & Alumni</span>
                </div>
            </a>

            <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-600">
                <a href="#layanan" class="hover:text-blue-700 transition">Layanan Utama</a>
                <a href="#galeri" class="hover:text-blue-700 transition">Fasilitas & Kegiatan</a>
                <a href="#alur" class="hover:text-blue-700 transition">Alur Sistem</a>
            </div>

            <div class="flex items-center space-x-3">
                @auth
                    <a href="{{ url('/dashboard') }}" class="px-4 py-2 bg-blue-700 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition shadow-sm">
                        Buka Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-semibold text-slate-700 hover:text-blue-700 transition">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-700 text-white text-sm font-semibold rounded-lg hover:bg-blue-800 transition shadow-sm">
                            Daftar
                        </a>
                    @endif
                @endauth
            </div>
        </div>
    </nav>

    <!-- 2. Hero Banner Utama -->
    <section class="relative bg-slate-900 text-white overflow-hidden">
        <img src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1600&q=80"
             alt="Gedung Fakultas Kampus"
             class="absolute inset-0 w-full h-full object-cover opacity-30">
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-24 md:py-32">
            <div class="max-w-2xl space-y-6">
                <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wider uppercase bg-blue-600/30 border border-blue-400/40 text-blue-200 rounded-full">
                    Portal Terpadu Fakultas & Program Studi
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight">
                    Rekam Jejak Prestasi Mahasiswa & Pemetaan Alumni
                </h1>
                <p class="text-base sm:text-lg text-slate-200 leading-relaxed">
                    Kelola portofolio kegiatan kemahasiswaan, verifikasi poin keaktifan SKPI berbantuan lampiran ACC prodi, serta pelaporan Tracer Study alumni dalam satu platform terintegrasi.
                </p>
                <div class="flex flex-wrap gap-4 pt-2">
                    <a href="{{ route('login') }}" class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow transition">
                        Masuk ke Portal SIKMA
                    </a>
                    <a href="#galeri" class="px-6 py-3 bg-white/10 hover:bg-white/20 text-white font-semibold rounded-lg border border-white/20 backdrop-blur transition">
                        Lihat Fasilitas & Kegiatan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Tiga Pilar Layanan Utama -->
    <section id="layanan" class="py-20 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-14">
            <h2 class="text-2xl sm:text-3xl font-bold text-slate-900">Tiga Peran Terintegrasi</h2>
            <p class="mt-3 text-slate-600 text-sm sm:text-base">Dirancang untuk menyederhanakan administrasi kemahasiswaan, validasi kegiatan, dan pendataan lulusan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                <div class="w-11 h-11 rounded-xl bg-blue-100 text-blue-700 flex items-center justify-center font-bold text-lg mb-5">
                    01
                </div>
                <h3 class="text-lg font-bold text-slate-900">Portofolio & Poin SKPI</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Mahasiswa mengajukan bukti lomba, kepengurusan organisasi, seminar, dan pengabdian masyarakat lengkap dengan lampiran ACC program studi.
                </p>
            </div>

            <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                <div class="w-11 h-11 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center font-bold text-lg mb-5">
                    02
                </div>
                <h3 class="text-lg font-bold text-slate-900">Verifikasi & Monitoring Admin</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Staf kemahasiswaan memeriksa keabsahan berkas lampiran dan menyetujui pengajuan dengan perhitungan bobot poin keaktifan secara otomatis.
                </p>
            </div>

            <div class="bg-white p-7 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md transition">
                <div class="w-11 h-11 rounded-xl bg-amber-100 text-amber-700 flex items-center justify-center font-bold text-lg mb-5">
                    03
                </div>
                <h3 class="text-lg font-bold text-slate-900">Tracer Study Alumni</h3>
                <p class="mt-2 text-sm text-slate-600 leading-relaxed">
                    Alumni memperbarui riwayat pekerjaan, wirausaha, maupun studi lanjut sebagai bahan evaluasi kurikulum dan akreditasi program studi.
                </p>
            </div>
        </div>
    </section>

    <!-- 4. Galeri Fasilitas & Kegiatan Mahasiswa -->
    <section id="galeri" class="py-20 bg-white border-y border-slate-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-700">Lingkungan Akademik</span>
                    <h2 class="text-2xl sm:text-3xl font-bold text-slate-900 mt-1">Fasilitas & Kegiatan Mahasiswa</h2>
                </div>
                <p class="text-sm text-slate-600 max-w-md mt-3 md:mt-0">
                    Dukungan laboratorium modern serta ekosistem organisasi dan kompetisi yang mendorong prestasi mahasiswa.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Kartu Foto 1 -->
                <div class="group rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 shadow-sm">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1517694712202-14dd9538aa97?auto=format&fit=crop&w=800&q=80"
                             alt="Laboratorium Rekayasa Perangkat Lunak"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-3 left-3 px-3 py-1 bg-slate-900/80 text-white text-xs font-semibold rounded-full">
                            Fasilitas Lab
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-900">Laboratorium Komputasi & Riset</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Fasilitas praktikum pemrograman, pengembangan sistem informasi, dan inkubasi proyek riset mahasiswa.
                        </p>
                    </div>
                </div>

                <!-- Kartu Foto 2 -->
                <div class="group rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 shadow-sm">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?auto=format&fit=crop&w=800&q=80"
                             alt="Kompetisi dan Kolaborasi Tim"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-3 left-3 px-3 py-1 bg-blue-700/90 text-white text-xs font-semibold rounded-full">
                            Prestasi & Lomba
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-900">Kompetisi Inovasi & Hackathon</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Partisipasi aktif delegasi mahasiswa dalam ajang kompetisi karya tulis ilmiah, UI/UX, dan rekayasa aplikasi tingkat nasional.
                        </p>
                    </div>
                </div>

                <!-- Kartu Foto 3 -->
                <div class="group rounded-2xl overflow-hidden border border-slate-200 bg-slate-50 shadow-sm">
                    <div class="relative h-56 overflow-hidden">
                        <img src="https://images.unsplash.com/photo-1524178232363-1fb2b075b655?auto=format&fit=crop&w=800&q=80"
                             alt="Seminar dan Pengabdian Masyarakat"
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
                        <span class="absolute top-3 left-3 px-3 py-1 bg-emerald-700/90 text-white text-xs font-semibold rounded-full">
                            Organisasi & Seminar
                        </span>
                    </div>
                    <div class="p-5">
                        <h3 class="font-bold text-slate-900">Himpunan & Seminar Akademik</h3>
                        <p class="text-xs text-slate-600 mt-1.5 leading-relaxed">
                            Kegiatan penguatan soft-skill, kepemimpinan organisasi kemahasiswaan, serta kuliah tamu bersama praktisi industri.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. CTA Penutup & Footer -->
    <section id="alur" class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-blue-700 rounded-3xl p-8 sm:p-12 text-white flex flex-col md:flex-row items-center justify-between gap-6 shadow-lg">
            <div class="max-w-xl">
                <h2 class="text-2xl sm:text-3xl font-bold">Siap Mengelola Data Akademik & Karier?</h2>
                <p class="text-blue-100 text-sm sm:text-base mt-2">
                    Masuk menggunakan akun mahasiswa, alumni, atau staf admin program studi untuk mengakses layanan SIKMA.
                </p>
            </div>
            <a href="{{ route('login') }}" class="px-7 py-3.5 bg-white text-blue-700 font-bold text-sm rounded-xl hover:bg-blue-50 transition shrink-0 shadow">
                Masuk Sekarang →
            </a>
        </div>
    </section>

    <footer class="bg-slate-900 text-slate-400 py-10 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div>
                <span class="font-bold text-white">SIKMA</span> — Sistem Informasi Kemahasiswaan & Alumni
            </div>
            <div class="text-xs text-slate-500">
                © {{ date('Y') }} Program Studi • Tugas Besar Pemrograman Internet
            </div>
        </div>
    </footer>

</body>
</html>