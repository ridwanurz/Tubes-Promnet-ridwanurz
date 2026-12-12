<section>
    <header>
        <h2 class="font-display text-xl uppercase tracking-tight text-black">
            INFORMASI PROFIL AKUN
        </h2>

        <p class="mt-2 font-mono-code text-xs text-zinc-700 leading-relaxed">
            Perbarui informasi nama lengkap dan alamat email yang terdaftar pada akun Anda.
        </p>
    </header>

    <form id="send-verification" method="post" action="{{ route('verification.send') }}">
        @csrf
    </form>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div>
            <label for="name" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                NAMA LENGKAP
            </label>
            <input
                id="name"
                name="name"
                type="text"
                value="{{ old('name', $user->name) }}"
                required
                autofocus
                autocomplete="name"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->get('name'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->get('name') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif
        </div>

        <div>
            <label for="email" class="block font-mono-code text-xs font-extrabold uppercase tracking-wider text-black mb-2">
                ALAMAT EMAIL
            </label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email', $user->email) }}"
                required
                autocomplete="username"
                class="w-full bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
            />
            @if ($errors->get('email'))
                <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                    @foreach ((array) $errors->get('email') as $message)
                        <li>{{ $message }}</li>
                    @endforeach
                </ul>
            @endif

            @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! $user->hasVerifiedEmail())
                <div class="mt-3 bg-[#F7F796] border-2 border-black p-4">
                    <p class="font-mono-code text-xs font-bold text-black">
                        Alamat email Anda belum diverifikasi.
                        <button form="send-verification" class="underline font-extrabold hover:text-[#7C3AED] ml-1 cursor-pointer">
                            Klik di sini untuk mengirim ulang email verifikasi.
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-mono-code text-xs font-extrabold text-emerald-800">
                            ✓ Tautan verifikasi baru telah dikirim ke alamat email Anda.
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="pt-3 border-t-2 border-black flex items-center gap-4">
            <button type="submit"
                    class="brutal-btn bg-[#7C3AED] hover:bg-[#6D28D9] text-white px-6 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer">
                SIMPAN PROFIL →
            </button>

            @if (session('status') === 'profile-updated')
                <span
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="bg-[#A3E635] text-black border-2 border-black px-3 py-1 font-mono-code text-xs font-extrabold uppercase"
                >
                    ✓ TERSIMPAN
                </span>
            @endif
        </div>
    </form>
</section>