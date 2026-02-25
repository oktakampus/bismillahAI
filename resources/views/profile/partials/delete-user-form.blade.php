<section class="space-y-6">
    <header>
        <h2 class="text-lg font-bold text-red-700 dark:text-red-400 uppercase tracking-tight transition-colors">
            {{ __('Hapus Akun Permanen') }}
        </h2>

        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400 font-medium transition-colors">
            {{ __('Setelah akun dihapus, semua data dan sumber daya akan dihapus secara permanen. Silakan unduh data yang ingin Anda simpan sebelum melanjutkan.') }}
        </p>
    </header>

    <button 
        x-data=""
        x-on:click.prevent="$dispatch('open-modal', 'confirm-user-deletion')"
        class="bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white font-black py-3 px-6 rounded-xl transition-all shadow-lg shadow-red-100 dark:shadow-none hover:shadow-red-200 dark:hover:shadow-red-900/40 active:scale-[0.98] uppercase tracking-widest text-xs"
    >
        {{ __('Hapus Akun Saya') }}
    </button>

    <x-modal name="confirm-user-deletion" :show="$errors->userDeletion->isNotEmpty()" focusable>
        <form method="post" action="{{ route('profile.destroy') }}" class="p-8 dark:bg-[#161b26] transition-colors">
            @csrf
            @method('delete')

            <h2 class="text-xl font-bold text-gray-900 dark:text-white uppercase tracking-tight transition-colors">
                {{ __('Konfirmasi Penghapusan Akun') }}
            </h2>

            <p class="mt-3 text-sm text-gray-500 dark:text-gray-400 leading-relaxed font-medium transition-colors">
                {{ __('Apakah Anda yakin? Masukkan password Anda untuk mengonfirmasi bahwa Anda ingin menghapus akun secara permanen.') }}
            </p>

            <div class="mt-6">
                <label for="password" class="block text-xs font-black text-gray-700 dark:text-gray-400 uppercase tracking-widest mb-2 ml-1 transition-colors">
                    {{ __('Password Konfirmasi') }}
                </label>

                <input 
                    id="password"
                    name="password"
                    type="password"
                    class="w-full md:w-3/4 px-4 py-3 bg-white dark:bg-[#0f141f] border-2 border-gray-300 dark:border-gray-700 focus:border-red-500 dark:focus:border-red-400 focus:ring-0 rounded-xl text-gray-800 dark:text-gray-200 font-medium transition-all shadow-sm placeholder-gray-400 dark:placeholder-gray-600"
                    placeholder="{{ __('Masukkan Password Anda') }}"
                />

                <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-2" />
            </div>

            <div class="mt-8 flex flex-col sm:flex-row justify-end gap-3">
                <button 
                    type="button"
                    x-on:click="$dispatch('close')"
                    class="order-2 sm:order-1 px-6 py-3 bg-white dark:bg-transparent border-2 border-gray-300 dark:border-gray-700 rounded-xl text-xs font-black text-gray-700 dark:text-gray-400 uppercase tracking-widest hover:bg-gray-50 dark:hover:bg-gray-800 transition-all"
                >
                    {{ __('Batalkan') }}
                </button>

                <button 
                    type="submit"
                    class="order-1 sm:order-2 px-6 py-3 bg-red-600 hover:bg-red-700 dark:bg-red-500 dark:hover:bg-red-600 text-white border-2 border-red-600 dark:border-red-500 rounded-xl text-xs font-black uppercase tracking-widest shadow-lg shadow-red-100 dark:shadow-none transition-all"
                >
                    {{ __('Ya, Hapus Akun') }}
                </button>
            </div>
        </form>
    </x-modal>
</section>