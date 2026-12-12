<section class="space-y-6">
    <header>
        <h2 class="font-display text-xl uppercase tracking-tight text-black">
            HAPUS AKUN PERMANEN
        </h2>

        <p class="mt-2 font-mono-code text-xs text-zinc-700 leading-relaxed">
            Setelah akun Anda dihapus, seluruh data dan berkas terkait akan terhapus secara permanen. Pastikan Anda telah menyimpan informasi penting sebelum melanjutkan.
        </p>
    </header>

    <button
        type="button"
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="brutal-btn bg-[#FF7A9E] hover:bg-[#f8628b] text-black px-5 py-3 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer"
    >
        HAPUS AKUN SAYA →
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="bg-white border-4 border-black p-6 sm:p-8">
            @csrf
            @method('delete')

            <div class="inline-block bg-[#FF7A9E] text-black border-2 border-black px-2.5 py-0.5 font-mono-code text-[11px] font-extrabold uppercase mb-3">
                KONFIRMASI PENGHAPUSAN
            </div>

            <h2 class="font-display text-xl sm:text-2xl uppercase tracking-tight text-black">
                YAKIN INGIN MENGHAPUS AKUN INI?
            </h2>

            <p class="mt-2 font-mono-code text-xs text-zinc-700 leading-relaxed">
                Tindakan ini tidak dapat dibatalkan. Masukkan kata sandi Anda di bawah untuk mengonfirmasi penghapusan akun secara permanen.
            </p>

            <div class="mt-6">
                <label for="password" class="sr-only">Password</label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    placeholder="Masukkan kata sandi konfirmasi..."
                    class="w-full sm:w-3/4 bg-white border-2 border-black px-4 py-3 text-sm font-medium text-black focus:outline-none focus:bg-[#F7F796]/30 focus:shadow-[4px_4px_0px_#000] transition"
                />

                @if ($errors->userDeletion->get('password'))
                    <ul class="mt-2 font-mono-code text-xs font-bold text-red-600 space-y-1">
                        @foreach ((array) $errors->userDeletion->get('password') as $message)
                            <li>{{ $message }}</li>
                        @endforeach
                    </ul>
                @endif
            </div>

            <div class="mt-6 pt-4 border-t-2 border-black flex flex-wrap justify-end gap-3">
                <button
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="brutal-btn bg-white text-black px-5 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer"
                >
                    BATAL
                </button>

                <button
                    type="submit"
                    class="brutal-btn bg-[#FF7A9E] hover:bg-[#f8628b] text-black px-5 py-2.5 font-mono-code text-xs font-extrabold uppercase tracking-wider cursor-pointer"
                >
                    YA, HAPUS AKUN
                </button>
            </div>
        </form>
    </x-modal>
</section>