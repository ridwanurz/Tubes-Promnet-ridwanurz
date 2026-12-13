<x-guest-layout>
    <!-- Header Form -->
    <div class="mb-6 pb-4 border-b-2 border-black">
        <span class="inline-block bg-[#A3E635] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase tracking-wider mb-2">
            AKTIVASI // VERIFIKASI EMAIL
        </span>
        <h2 class="font-display text-2xl uppercase tracking-tight text-black">
            CEK KOTAK MASUK EMAIL
        </h2>
        <p class="mt-2 font-mono-code text-xs text-zinc-700 leading-relaxed">
            Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi alamat email Anda dengan mengklik tautan yang baru saja kami kirimkan. Jika tidak menerima emailnya, kami dapat mengirimkannya kembali.
        </p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-5 bg-[#A3E635] border-2 border-black px-4 py-3 font-mono-code text-xs font-extrabold text-black">
            ✓ Tautan verifikasi baru telah dikirim ke alamat email yang Anda daftarkan.
        </div>
    @endif

    <div class="mt-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <button type="submit"
                    class="w-full sm:w-auto brutal-btn bg-[#7C3AED] hover:bg-[#6D28D9] text-white py-3 px-5 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                KIRIM ULANG EMAIL VERIFIKASI →
            </button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit"
                    class="brutal-btn bg-white hover:bg-[#FF7A9E] text-black py-3 px-5 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                KELUAR
            </button>
        </form>
    </div>
</x-guest-layout>