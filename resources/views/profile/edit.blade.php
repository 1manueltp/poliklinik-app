<x-layouts.app title="Profile & Ganti Password">

    {{-- Header --}}
    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">
            Profile Saya
        </h2>
        <p class="text-sm text-slate-500 mt-1">
            Informasi akun Anda dan pengaturan keamanan password.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        {{-- Informasi Akun --}}
        <div class="lg:col-span-5">
            <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
                <div class="card-body p-6">
                    <div class="flex items-center gap-4 pb-5 border-b border-slate-200">
                        <div class="w-14 h-14 rounded-2xl bg-[#1e2d6b] text-white flex items-center justify-center text-xl font-bold shadow-sm">
                            {{ strtoupper(substr($user->nama ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <h3 class="text-lg font-bold text-slate-800">{{ $user->nama }}</h3>
                            <span class="inline-block mt-1 px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider rounded-md bg-indigo-50 text-indigo-700 border border-indigo-200">
                                {{ $user->role }}
                            </span>
                        </div>
                    </div>

                    <div class="mt-5 flex flex-col gap-3.5 text-sm">
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500 font-medium">Email</span>
                            <span class="text-slate-800 font-semibold text-right">{{ $user->email }}</span>
                        </div>

                        @if($user->role === 'pasien')
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500 font-medium">No. Rekam Medis</span>
                            <span class="text-slate-800 font-semibold text-right">{{ $user->no_rm ?? '-' }}</span>
                        </div>
                        @endif

                        @if($user->role === 'dokter')
                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500 font-medium">Poli</span>
                            <span class="text-slate-800 font-semibold text-right">{{ $user->poli->nama_poli ?? '-' }}</span>
                        </div>
                        @endif

                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500 font-medium">No. KTP</span>
                            <span class="text-slate-800 text-right">{{ $user->no_ktp ?? '-' }}</span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500 font-medium">No. HP</span>
                            <span class="text-slate-800 text-right">{{ $user->no_hp ?? '-' }}</span>
                        </div>

                        <div class="flex justify-between gap-4">
                            <span class="text-slate-500 font-medium">Alamat</span>
                            <span class="text-slate-800 text-right">{{ $user->alamat ?? '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Ganti Password --}}
        <div class="lg:col-span-7">
            <div class="card bg-base-100 shadow-md rounded-2xl border border-slate-200">
                <div class="card-body p-6 sm:p-8">
                    <div class="flex items-center gap-2.5 pb-4 mb-5 border-b border-slate-200">
                        <i class="fas fa-key text-[#2d4499]"></i>
                        <h3 class="text-lg font-bold text-slate-800">Ganti Password</h3>
                    </div>

                    <form action="{{ route('profile.password.update') }}" method="POST" novalidate>
                        @csrf
                        @method('PUT')

                        {{-- Password Lama --}}
                        <div class="mb-5">
                            <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Password Lama <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" name="current_password" id="current_password"
                                    placeholder="Masukkan password lama..."
                                    class="w-full px-4 py-2.5 pr-11 border-2 rounded-lg text-sm focus:outline-none focus:border-[#2d4499] @error('current_password') border-red-500 @else border-slate-200 @enderror">
                                <button type="button" onclick="toggleProfilePassword('current_password', 'icon_current')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                    <i id="icon_current" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('current_password')
                                <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Password Baru --}}
                        <div class="mb-5">
                            <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Password Baru <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" name="password" id="password"
                                    placeholder="Masukkan password baru (minimal 6 karakter)..."
                                    class="w-full px-4 py-2.5 pr-11 border-2 rounded-lg text-sm focus:outline-none focus:border-[#2d4499] @error('password') border-red-500 @else border-slate-200 @enderror">
                                <button type="button" onclick="toggleProfilePassword('password', 'icon_new')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                    <i id="icon_new" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('password')
                                <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Konfirmasi Password Baru --}}
                        <div class="mb-6">
                            <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Konfirmasi Password Baru <span class="text-red-500">*</span>
                            </label>
                            <div class="relative">
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    placeholder="Ulangi password baru..."
                                    class="w-full px-4 py-2.5 pr-11 border-2 rounded-lg text-sm focus:outline-none focus:border-[#2d4499] @error('password_confirmation') border-red-500 @else border-slate-200 @enderror">
                                <button type="button" onclick="toggleProfilePassword('password_confirmation', 'icon_confirm')"
                                    class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                    <i id="icon_confirm" class="fas fa-eye text-sm"></i>
                                </button>
                            </div>
                            @error('password_confirmation')
                                <p class="text-xs text-red-500 mt-1.5 font-medium">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="inline-flex items-center gap-2 px-6 py-2.5 bg-[#2d4499] hover:bg-[#1e2d6b] text-white text-sm font-semibold rounded-xl transition shadow-sm">
                                <i class="fas fa-save text-xs"></i>
                                Simpan Password Baru
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>

    @push('scripts')
    <script>
        function toggleProfilePassword(inputId, iconId) {
            const input = document.getElementById(inputId);
            const icon = document.getElementById(iconId);

            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        }
    </script>
    @endpush

</x-layouts.app>
