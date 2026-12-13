<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GRID - Graduate & Student Record Integrated Database</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-black antialiased selection:bg-[#A3E635] selection:text-black">

    <!-- 1. Navbar -->
    <nav class="sticky top-0 z-50 bg-white border-b-2 border-black">
        <div class="max-w-7xl mx-auto flex items-stretch justify-between h-16">
            <!-- Brand Block Hijau Lime -->
            <a href="{{ url('/') }}" class="bg-[#A3E635] border-r-2 border-black px-6 flex items-center font-display text-xl tracking-tight text-black hover:bg-[#93d626] transition">
                GRID
            </a>

            <!-- Menu Tengah -->
            <div class="hidden md:flex items-center space-x-8 font-mono-code text-xs font-bold tracking-wider uppercase">
                <a href="#fitur" class="hover:text-[#7C3AED] transition">FITUR</a>
                <a href="#fasilitas" class="hover:text-[#7C3AED] transition">FASILITAS</a>
                <a href="#peran" class="hover:text-[#7C3AED] transition">PERAN</a>
                <a href="#alur" class="hover:text-[#7C3AED] transition">ALUR SKPI</a>
            </div>

            <!-- CTA Kanan Ungu -->
            @auth
                <a href="{{ url('/dashboard') }}" class="bg-[#7C3AED] hover:bg-[#6D28D9] text-white border-l-2 border-black px-6 flex items-center font-mono-code text-xs font-bold tracking-wider uppercase transition">
                    BUKA DASHBOARD →
                </a>
            @else
                <a href="{{ route('login') }}" class="bg-[#7C3AED] hover:bg-[#6D28D9] text-white border-l-2 border-black px-6 flex items-center font-mono-code text-xs font-bold tracking-wider uppercase transition">
                    MASUK PORTAL →
                </a>
            @endauth
        </div>
    </nav>

    <!-- 2. Hero Split Section -->
    <section class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-2 border-b-2 border-black">
        <!-- Kiri: Grid Putih + Typography -->
        <div class="bg-grid-pattern p-8 sm:p-12 lg:p-14 border-b-2 lg:border-b-0 lg:border-r-2 border-black flex flex-col justify-between">
            <div>
                <span class="inline-block bg-[#7C3AED] text-white border-2 border-black px-3 py-1 font-mono-code text-xs font-bold uppercase tracking-wider">
                    PORTAL RESMI GRID
                </span>

                <h1 class="mt-6 font-display text-4xl sm:text-5xl xl:text-6xl leading-[1.05] tracking-tight uppercase text-black">
                    REKAM JEJAK<br>
                    PRESTASI<br>
                    & ALUMNI
                </h1>

                <p class="mt-6 text-base sm:text-lg text-zinc-700 max-w-md leading-relaxed">
                    Platform digital terpadu untuk mencatat rekam jejak prestasi mahasiswa, verifikasi poin SKPI program studi, dan pemetaan karier alumni.
                </p>

                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('login') }}" class="brutal-btn bg-[#A3E635] text-black px-5 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2">
                        MASUK KE PORTAL <span>↗</span>
                    </a>
                    <a href="#fasilitas" class="brutal-btn bg-white text-black px-5 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2">
                        CEK FASILITAS <span>↓</span>
                    </a>
                </div>
            </div>

        <div class="mt-12 pt-6">
                <p class="font-mono-code text-[11px] font-bold uppercase tracking-wider text-black mb-2">KANAL RESMI & SOSMED</p>
            <div class="flex flex-wrap gap-2.5">
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer"
                       class="brutal-btn bg-[#FF7A9E] text-black px-4 py-2 font-mono-code text-xs font-extrabold uppercase tracking-wider">
                        INSTAGRAM ↗
                    </a>

                    <a href="https://linkedin.com" target="_blank" rel="noopener noreferrer"
                       class="brutal-btn bg-[#7C3AED] text-white px-4 py-2 font-mono-code text-xs font-extrabold uppercase tracking-wider">
                        LINKEDIN ↗
                    </a>

                    <a href="https://kemakom.org" target="_blank" rel="noopener noreferrer"
                       class="brutal-btn bg-[#A3E635] text-black px-4 py-2 font-mono-code text-xs font-extrabold uppercase tracking-wider">
                        KEMAKOM ↗
                    </a>
                </div>
            </div>
        </div>

        <!-- Kanan: Panel Pink + Foto + Code Block Ungu -->
    <div class="bg-[#FF7A9E] p-8 sm:p-12 flex flex-col justify-center items-center gap-6">
        <div class="w-full max-w-md brutal-box-lg bg-white overflow-hidden">
            <img src="{{ asset('images/grid-hero.jpg') }}"
                 alt="Banner GRID"
                 class="w-full h-64 object-cover border-2 border-black transition-opacity duration-200">
        </div>

            <div class="w-full max-w-md brutal-box-lg bg-[#7C3AED] p-5 text-white font-mono-code text-xs sm:text-sm leading-relaxed">
                <p><span class="text-[#FF7A9E] font-bold">#include</span> <span class="text-[#FDE047]"><stdio.h></span></p>
                <p class="mt-1"><span class="text-[#A3E635] font-bold">int</span> main() {</p>
                <p class="pl-4">printf(<span class="text-[#FDE047]">"KEMAKOM JUARA\n"</span>);</p>
                <p class="pl-4"><span class="text-[#A3E635] font-bold">return</span> 0;</p>
                <p>}</p>
                <div class="mt-3 pt-2.5 border-t border-white/25 flex items-center justify-between text-xs">
                    <span class="text-purple-200">> Output:</span>
                    <span class="bg-[#A3E635] text-black px-2 py-0.5 font-extrabold border border-black">KEMAKOM JUARA</span>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Strip Fitur Horizontal -->
    <section id="fitur" class="max-w-7xl mx-auto grid grid-cols-2 md:grid-cols-6 border-b-2 border-black">
        <div class="bg-[#7C3AED] text-white p-5 border-b-2 md:border-b-0 border-r-2 border-black flex flex-col justify-between">
            <span class="font-display text-lg uppercase">FITUR</span>
            <span class="font-mono-code text-xs">→</span>
        </div>
        <div class="bg-zinc-100 p-5 border-b-2 md:border-b-0 border-r-2 border-black flex items-center justify-center font-mono-code text-xs font-extrabold uppercase text-center">
            POIN SKPI
        </div>
        <div class="bg-zinc-100 p-5 border-b-2 md:border-b-0 border-r-2 border-black flex items-center justify-center font-mono-code text-xs font-extrabold uppercase text-center">
            VERIFIKASI
        </div>
        <div class="bg-zinc-100 p-5 border-b-2 md:border-b-0 border-r-2 border-black flex items-center justify-center font-mono-code text-xs font-extrabold uppercase text-center">
            TRACER STUDY
        </div>
        <div class="bg-zinc-100 p-5 border-r-2 border-black flex items-center justify-center font-mono-code text-xs font-extrabold uppercase text-center">
            LAB RISET
        </div>
        <div class="bg-zinc-100 p-5 flex items-center justify-center font-mono-code text-xs font-extrabold uppercase text-center">
            TRANSKRIP
        </div>
    </section>

    <!-- 4. Fasilitas & Kegiatan + 3 Peran Utama -->
    <section id="fasilitas" class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 border-b-2 border-black">
        <!-- Kiri (7 kolom): Fasilitas & Kegiatan Interaktif -->
        <div class="lg:col-span-7 p-8 sm:p-10 border-b-2 lg:border-b-0 lg:border-r-2 border-black bg-white"
             x-data="fasilitasCarousel()"
             @keydown.window.arrow-left="prev()"
             @keydown.window.arrow-right="next()">

            <!-- Header + Tombol < dan > -->
            <div class="flex items-start justify-between gap-4">
                <div>
                    <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight">FASILITAS & KEGIATAN</h2>
                    <a href="{{ route('login') }}" class="mt-3 brutal-btn bg-white px-4 py-2 inline-block font-mono-code text-xs font-bold uppercase">
                        LIHAT SEMUA KEGIATAN →
                    </a>
                </div>

                <div class="flex items-center gap-2.5 shrink-0">
                    <button type="button" @click="prev()" aria-label="Sebelumnya"
                            style="width: 44px; height: 44px; min-width: 44px;"
                            class="brutal-btn bg-[#FF7A9E] hover:bg-[#ff618b] flex items-center justify-center font-mono-code text-xl font-extrabold cursor-pointer select-none">
                        <
                    </button>
                    <button type="button" @click="next()" aria-label="Berikutnya"
                            style="width: 44px; height: 44px; min-width: 44px;"
                            class="brutal-btn bg-[#FF7A9E] hover:bg-[#ff618b] flex items-center justify-center font-mono-code text-xl font-extrabold cursor-pointer select-none">
                        >
                    </button>
                </div>
            </div>

            <!-- Kartu Highlight yang Berganti -->
            <div class="mt-8 brutal-box-lg bg-white overflow-hidden">
                <div class="bg-[#FF7A9E] p-4 border-b-2 border-black relative">
                    <img :src="current.img" :alt="current.title"
                         class="w-full h-64 object-cover border-2 border-black transition-opacity duration-200">
                    <span class="absolute bottom-6 right-6 bg-[#7C3AED] text-white border-2 border-black px-3 py-1 font-mono-code text-[11px] font-bold uppercase"
                          x-text="current.badge"></span>
                </div>

                <div class="p-6">
                    <h3 class="font-display text-xl uppercase" x-text="current.title"></h3>
                    <p class="mt-2 text-sm text-zinc-700 leading-relaxed min-h-[44px]" x-text="current.desc"></p>

                    <div class="mt-4 flex flex-wrap gap-2">
                        <template x-for="tag in current.tags" :key="tag">
                            <span class="border-2 border-black px-2.5 py-1 font-mono-code text-[11px] font-bold uppercase bg-white" x-text="tag"></span>
                        </template>
                    </div>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">
                        <a href="{{ route('login') }}" class="brutal-btn bg-white px-4 py-2 inline-block font-mono-code text-xs font-extrabold uppercase">
                            AJUKAN PRESTASI →
                        </a>

                        <!-- Dot Indikator Klik Langsung -->
                        <div class="flex items-center gap-2">
                            <template x-for="(item, idx) in items" :key="idx">
                                <button type="button" @click="active = idx"
                                        :style="active === idx ? 'width: 28px; height: 14px; background-color: #7C3AED;' : 'width: 14px; height: 14px; background-color: #ffffff;'"
                                        class="border-2 border-black transition-all cursor-pointer"
                                        :aria-label="'Slide ' + (idx + 1)"></button>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Kanan (5 kolom): 3 Peran Utama (Lime Green) -->
        <div id="peran" class="lg:col-span-5 bg-[#A3E635] p-8 sm:p-10 flex flex-col justify-between">
            <div>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight">3 PERAN UTAMA</h2>

                <div class="mt-6 space-y-4">
                    <div class="brutal-box bg-zinc-100 p-5">
                        <p class="font-mono-code text-xs font-bold text-[#7C3AED] uppercase">MAHASISWA</p>
                        <h3 class="mt-1 font-display text-base uppercase">PORTOFOLIO & POIN SKPI</h3>
                    </div>

                    <div class="brutal-box bg-zinc-100 p-5">
                        <p class="font-mono-code text-xs font-bold text-[#7C3AED] uppercase">ADMIN PRODI</p>
                        <h3 class="mt-1 font-display text-base uppercase">VERIFIKASI BERKAS ACC</h3>
                    </div>

                    <div class="brutal-box bg-zinc-100 p-5">
                        <p class="font-mono-code text-xs font-bold text-[#7C3AED] uppercase">ALUMNI</p>
                        <h3 class="mt-1 font-display text-base uppercase">TRACER STUDY & KARIER</h3>
                    </div>
                </div>
            </div>

            <div class="mt-8">
                <a href="{{ route('login') }}" class="brutal-btn bg-white w-full py-3.5 text-center block font-mono-code text-xs font-extrabold uppercase tracking-wider">
                    PILIH AKSES MASUK →
                </a>
            </div>
        </div>
    </section>

    <!-- 5. Alur SKPI + Banner CTA -->
    <section id="alur" class="max-w-7xl mx-auto grid grid-cols-1 lg:grid-cols-12 border-b-2 border-black">
        <!-- Strip Kiri Pink (2 kolom) -->
        <div class="lg:col-span-2 bg-[#FF7A9E] p-6 border-b-2 lg:border-b-0 lg:border-r-2 border-black flex lg:flex-col justify-between">
            <span class="font-display text-xl uppercase leading-tight">ALUR<br class="hidden lg:inline"> SKPI</span>
            <span class="font-mono-code text-sm font-bold">→</span>
        </div>

        <!-- Tengah Langkah (6 kolom) -->
        <div class="lg:col-span-6 bg-white p-8 sm:p-10 border-b-2 lg:border-b-0 lg:border-r-2 border-black space-y-6">
            <div class="border-l-2 border-black pl-4">
                <h3 class="font-bold text-base uppercase">01. UNGGAH BUKTI KEGIATAN</h3>
                <p class="mt-1 text-sm text-zinc-600">Input nama kegiatan, kategori bobot poin, dan lampiran PDF/JPG surat ACC prodi.</p>
            </div>

            <div class="border-l-2 border-black pl-4">
                <h3 class="font-bold text-base uppercase">02. VALIDASI ADMIN PRODI</h3>
                <p class="mt-1 text-sm text-zinc-600">Admin memverifikasi keabsahan berkas; status berubah dari PENDING menjadi DISETUJUI.</p>
            </div>

            <div class="border-l-2 border-black pl-4">
                <h3 class="font-bold text-base uppercase text-black">03. KALKULASI & PEMETAAN</h3>
                <p class="mt-1 text-sm text-zinc-600">Poin terkunci di transkrip SKPI dan terhubung ke jaringan tracer study pasca-kelulusan.</p>
            </div>

            <div class="pt-2">
                <a href="{{ route('login') }}" class="brutal-btn bg-white px-5 py-2.5 inline-block font-mono-code text-xs font-extrabold uppercase">
                    BUKA DASHBOARD →
                </a>
            </div>
        </div>

        <!-- Kanan Ungu Grid (4 kolom) -->
        <div class="lg:col-span-4 bg-violet-grid p-8 sm:p-10 text-white flex flex-col justify-center">
            <h2 class="font-display text-2xl sm:text-3xl uppercase leading-tight">
                MARI KELOLA DATA AKADEMIK & KARIER
            </h2>
            <div class="mt-6">
                <a href="{{ route('login') }}" class="brutal-btn bg-white text-black px-6 py-3 inline-block font-mono-code text-xs font-extrabold uppercase">
                    GAS MASUK →
                </a>
            </div>
        </div>
    </section>

    <!-- 6. Footer -->
    <footer class="max-w-7xl mx-auto grid grid-cols-1 md:grid-cols-12">
        <div class="md:col-span-3 bg-[#A3E635] p-5 border-b-2 md:border-b-0 md:border-r-2 border-black font-display text-sm uppercase flex items-center">
            GRID
        </div>
        <div class="md:col-span-6 bg-white p-5 border-b-2 md:border-b-0 md:border-r-2 border-black font-mono-code text-xs font-bold uppercase flex items-center justify-center text-center">
            © {{ date('Y') }} GRID — DIREKTORAT KEMAHASISWAAN & ALUMNI
        </div>
        <div class="md:col-span-3 bg-white p-4 flex items-center justify-center gap-2">
            <a href="{{ url('/') }}" class="w-9 h-9 border-2 border-black flex items-center justify-center hover:bg-[#A3E635] transition font-mono-code text-xs font-bold">H</a>
            <a href="{{ route('login') }}" class="w-9 h-9 border-2 border-black flex items-center justify-center hover:bg-[#A3E635] transition font-mono-code text-xs font-bold">→</a>
            <a href="{{ route('dashboard') }}" class="w-9 h-9 border-2 border-black flex items-center justify-center hover:bg-[#A3E635] transition font-mono-code text-xs font-bold">▦</a>
        </div>
    </footer>

    <script>
        function fasilitasCarousel() {
            return {
                active: 0,
                items: [
                    {
                        title: 'DINAMIK COMPETITIVE PROGRAMMING',
                        badge: 'LOMBA',
                        desc: 'Ajang menyelesaikan soal logika, matematika, dan algoritma menggunakan kode program dalam batas waktu dan memori tertentu. Fokus utamanya adalah merancang algoritma yang tepat lalu menerjemahkannya menjadi kode yang cepat dan akurat.',
                        img: "{{ asset('images/cp.jpg') }}",
                        alt: 'Mahasiswa sedang mengikuti lomba Competitive Programming',
                        tags: ['SKPI +30', 'DCP', 'NASIONAL']
                    },
                    {
                        title: 'TOUR FASILITAS LAB & TEKNOLOGI',
                        badge: 'FASILITAS LAB',
                        desc: 'Ruang kerja riset terapan, rekayasa perangkat lunak, dan pengembangan sistem cerdas untuk mendukung skripsi maupun proyek kolaborasi dosen.',
                        img: "{{ asset('images/lab.jpg') }}",
                        alt: 'Mahasiswa sedang melakukan tour fasilitas lab dan teknologi',
                        tags: ['FASILITAS LAB', 'RISET AI', 'SOFTWARE']
                    },
                    {
                        title: 'KEPENGURUSAN HIMPUNAN',
                        badge: 'ORGANISASI KAMPUS',
                        desc: 'Wadah kepemimpinan mahasiswa Ilmu Komputer dan Pendidikan Ilmu Komputer dalam merancang program kerja, pelatihan teknis, dan kepanitiaan skala Fakultas maupun skala Universitas.',
                        img: "{{ asset('images/wisgel.jpeg') }}",
                        alt: 'Mahasiswa sedang mengikuti kepengurusan himpunan',
                        tags: ['SKPI +20', 'KEMAKOM', 'LEADERSHIP']
                    },
                    {
                        title: 'SEMINAR TALK WITH ALUMNI',
                        badge: 'SEMINAR & NETWORKING',
                        desc: 'Sesi berbagi pengalaman karier, bedah arsitektur software, dan persiapan masuk industri teknologi langsung bersama para alumni.',
                        img: "{{ asset('images/seminar.jpg') }}",
                        alt: 'Mahasiswa sedang mengikuti seminar talk with alumni',
                        tags: ['SKPI +15', 'TECH TALK', 'ALUMNI']
                    },
                    {
                        title: 'PENGABDIAN PADA MASYARAKAT',
                        badge: 'PENGABDIAN SOSIAL',
                        desc: 'Implementasi sistem informasi, pelatihan literasi digital, dan pendampingan transformasi teknologi bagi UMKM serta sekolah binaan.',
                        img: "{{ asset('images/p2m.jpg') }}",
                        alt: 'Mahasiswa sedang melakukan pengabdian pada masyarakat',
                        tags: ['SKPI +25', 'PENGABDIAN', 'DAMPAK NYATA']
                    }
                ],
                get current() {
                    return this.items[this.active];
                },
                next() {
                    this.active = (this.active + 1) % this.items.length;
                },
                prev() {
                    this.active = (this.active - 1 + this.items.length) % this.items.length;
                }
            }
        }
    </script>
</body>
</html>