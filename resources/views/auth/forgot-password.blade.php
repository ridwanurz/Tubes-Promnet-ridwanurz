<x-guest-layout>
    <!-- Header Form -->
    <div class="mb-6 pb-4 border-b-2 border-black">
        <span class="inline-block bg-[#FF7A9E] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[10px] font-extrabold uppercase tracking-wider mb-2">
            PEMULIHAN // KATA SANDI
        </span>
        <h2 class="font-display text-2xl uppercase tracking-tight text-black">
            LUPA KATA SANDI?
        </h2>
        <p class="mt-2 font-mono-code text-xs text-zinc-700 leading-relaxed">
            Tidak masalah. Masukkan alamat email akun Anda dan kami akan mengirimkan tautan untuk mengatur ulang kata sandi baru.
        </p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="mb-5 bg-[#A3E635] border-2 border-black px-4 py-3 font-mono-code text-xs font-bold text-black">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
        @csrf

        <!-- Email Address -->
        <div>
            <label for="email" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                ALAMAT EMAIL TERDAFTAR
            </label>
            <input
                id="email"
                type="email"
                name="email"
                value="{{ old('email') }}"
                required
                autofocus
                placeholder="nama@email.com"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->get('email'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->get('email') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <!-- Submit Button -->
        <div class="pt-2">
            <button type="submit"
                    class="w-full brutal-btn bg-[#7C3AED] hover:bg-[#6D28D9] text-white py-3.5 px-6 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                KIRIM LINK RESET PASSWORD →
            </button>
        </div>

        @if (Route::has('login'))
            <div class="pt-4 border-t-2 border-black text-center font-mono-code text-xs text-zinc-700">
                Ingat kata sandi Anda?
                <a href="{{ route('login') }}" class="font-extrabold uppercase underline text-black hover:text-[#7C3AED] ml-1">
                    KEMBALI KE LOGIN
                </a>
            </div>
        @endif
    </form>
</x-guest-layout>