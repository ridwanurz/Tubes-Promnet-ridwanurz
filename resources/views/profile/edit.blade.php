<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-block bg-black text-white px-2.5 py-0.5 font-mono-code text-[11px] font-bold uppercase tracking-wider mb-1">
                    PENGATURAN // AKUN PENGGUNA
                </span>
                <h2 class="font-display text-2xl sm:text-3xl uppercase tracking-tight text-black">
                    PROFIL & KEAMANAN AKUN
                </h2>
            </div>

            <a href="{{ url()->previous() }}"
               class="brutal-btn bg-white text-black px-4 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider inline-flex items-center gap-2 self-start sm:self-auto">
                <span>← KEMBALI</span>
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-8">

            <!-- Card 1: Informasi Profil -->
            <div class="brutal-box-lg bg-white overflow-hidden">
                <div class="bg-[#7C3AED] text-white px-6 py-4 border-b-2 border-black flex items-center justify-between">
                    <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                        01 // INFORMASI IDENTITAS AKUN
                    </span>
                    <span class="bg-[#A3E635] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase">
                        DATA DASAR
                    </span>
                </div>
                <div class="p-6 sm:p-8 max-w-2xl">
                    @include('profile.partials.update-profile-information-form')
                </div>
            </div>

            <!-- Card 2: Ubah Password -->
            <div class="brutal-box-lg bg-white overflow-hidden">
                <div class="bg-[#F7F796] text-black px-6 py-4 border-b-2 border-black flex items-center justify-between">
                    <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                        02 // PERBARUI KATA SANDI
                    </span>
                    <span class="bg-black text-[#F7F796] px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase">
                        KEAMANAN
                    </span>
                </div>
                <div class="p-6 sm:p-8 max-w-2xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <!-- Card 3: Hapus Akun -->
            <div class="brutal-box-lg bg-white overflow-hidden">
                <div class="bg-[#FF7A9E] text-black px-6 py-4 border-b-2 border-black flex items-center justify-between">
                    <span class="font-mono-code text-xs font-extrabold uppercase tracking-wider">
                        03 // ZONA BERBAHAYA
                    </span>
                    <span class="bg-black text-[#FF7A9E] px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase">
                        HAPUS AKUN
                    </span>
                </div>
                <div class="p-6 sm:p-8 max-w-2xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

        </div>
    </div>
</x-app-layout>