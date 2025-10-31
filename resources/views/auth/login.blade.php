<x-guest-layout>
    <div class="mb-6 text-center">
        <div class="flex justify-center">
            {{-- <img src="{{ asset('logo.png') }}" alt="Logo Smart Stock" style="width: 250px !important;"> --}}
        </div>
        <h1 class="text-3xl font-bold text-gray-800">Smart Stock</h1>
        <p class="text-sm text-gray-500">Mengelola Stok Barang Dengan Mudah</p>
    </div>

    <!-- Demo Login Info -->
    <div class="mb-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
        <p class="text-sm font-semibold text-blue-800 mb-2 flex items-center">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                    clip-rule="evenodd" />
            </svg>
            Demo Login - Aplikasi Ini Hanya Untuk Demo
        </p>
        <p class="text-xs text-blue-700 mb-3">
            Klik tombol di bawah untuk otomatis mengisi email & password, lalu klik "Log in"
        </p>
        <div class="flex justify-center gap-3">
            <button type="button" onclick="loginAsDemo()"
                class="flex-1 px-4 py-2.5 text-sm font-medium bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors shadow-sm">
                <div class="flex flex-col items-center">
                    <span class="font-bold">Admin</span>
                    {{-- <span class="text-xs opacity-90">Kelola Stok & Transaksi</span> --}}
                </div>
            </button>
            <button type="button" onclick="loginAsOwner()"
                class="flex-1 px-4 py-2.5 text-sm font-medium bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors shadow-sm">
                <div class="flex flex-col items-center">
                    <span class="font-bold">Owner</span>
                    {{-- <span class="text-xs opacity-90">Lihat Laporan & Analisis</span> --}}
                </div>
            </button>
        </div>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')"
                required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox"
                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500" name="remember">
                <span class="ms-2 text-sm text-gray-600">{{ __('Remember me') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            @if (Route::has('password.request'))
                {{-- <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
                    href="{{ route('password.request') }}">
                    {{ __('Forgot your password?') }}
                </a> --}}
            @endif

            <x-primary-button class="ms-3">
                {{ __('Log in') }}
            </x-primary-button>
        </div>
    </form>
    <script>
        function loginAsDemo() {
            document.getElementById('email').value = 'admin@gmail.com';
            document.getElementById('password').value = 'password';
            // Auto focus ke tombol login
            document.querySelector('button[type="submit"]').focus();
            // Tampilkan notifikasi
            showNotification('Admin', 'Kredensial admin telah diisi. Klik tombol "Log in" untuk masuk.');
        }

        function loginAsOwner() {
            document.getElementById('email').value = 'owner@gmail.com';
            document.getElementById('password').value = 'password';
            // Auto focus ke tombol login
            document.querySelector('button[type="submit"]').focus();
            // Tampilkan notifikasi
            showNotification('Owner', 'Kredensial owner telah diisi. Klik tombol "Log in" untuk masuk.');
        }

        function showNotification(role, message) {
            // Cek jika ada notifikasi sebelumnya, hapus dulu
            const existingNotif = document.querySelector('.demo-notification');
            if (existingNotif) {
                existingNotif.remove();
            }

            // Buat notifikasi baru
            const notif = document.createElement('div');
            notif.className =
                'demo-notification fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 animate-fade-in';
            notif.innerHTML = `
                <div class="flex items-center gap-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                    </svg>
                    <div>
                        <p class="font-semibold">${role} dipilih!</p>
                        <p class="text-sm opacity-90">${message}</p>
                    </div>
                </div>
            `;
            document.body.appendChild(notif);

            // Hapus notifikasi setelah 4 detik
            setTimeout(() => {
                notif.style.opacity = '0';
                notif.style.transform = 'translateY(-20px)';
                notif.style.transition = 'all 0.3s ease';
                setTimeout(() => notif.remove(), 300);
            }, 4000);
        }
    </script>
    <style>
        @keyframes fade-in {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .animate-fade-in {
            animation: fade-in 0.3s ease;
        }
    </style>
</x-guest-layout>
