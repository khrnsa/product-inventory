<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-tr from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-blue-600 mb-1">Masuk ke ProdukKu</h1>
            <p class="text-sm text-gray-500 mb-6">Silakan masuk dengan akun Anda untuk melanjutkan.</p>

            @if (session('status'))
                <div class="mb-4 text-sm text-green-700 bg-green-50 rounded-md p-3">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username" class="mt-1 w-full px-4 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
                    @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-2">
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="current-password" class="mt-1 w-full px-4 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
                    @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between mt-4">
                    <label for="remember_me" class="flex items-center text-sm text-gray-600">
                        <input id="remember_me" name="remember" type="checkbox" class="h-4 w-4 text-blue-600 rounded" />
                        <span class="ml-2">Ingat Saya</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-sm text-blue-600 hover:underline">Lupa kata sandi?</a>
                    @endif
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-blue-300">Masuk</button>
                </div>
            </form>

            <p class="text-center text-sm text-gray-500 mt-4">Belum punya akun? <a href="{{ route('register') }}" class="text-blue-600 hover:underline">Daftar</a></p>
        </div>
    </div>
</x-guest-layout>
