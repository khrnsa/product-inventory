<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-tr from-gray-50 to-gray-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="w-full max-w-md bg-white rounded-2xl shadow-lg p-8">
            <h1 class="text-2xl font-bold text-blue-600 mb-1">Daftar ke ProdukKu</h1>
            <p class="text-sm text-gray-500 mb-6">Buat akun untuk mulai menggunakan ProdukKu.</p>

            @if ($errors->any())
                <div class="mb-4 text-sm text-red-700 bg-red-50 rounded-md p-3">Masukkan data yang valid.</div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="mt-1 w-full px-4 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
                    @error('name') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" class="mt-1 w-full px-4 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
                    @error('email') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-4">
                    <label for="password" class="block text-sm font-medium text-gray-700">Kata Sandi</label>
                    <input id="password" name="password" type="password" required autocomplete="new-password" class="mt-1 w-full px-4 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
                    @error('password') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="mb-2">
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Konfirmasi Kata Sandi</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-1 w-full px-4 py-3 rounded-full border border-gray-200 focus:outline-none focus:ring-2 focus:ring-blue-300 shadow-sm" />
                    @error('password_confirmation') <p class="text-sm text-red-600 mt-1">{{ $message }}</p> @enderror
                </div>

                <div class="flex items-center justify-between mt-4">
                    <div class="text-sm text-gray-600">Sudah punya akun?</div>
                    <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">Masuk</a>
                </div>

                <div class="mt-6">
                    <button type="submit" class="w-full py-3 rounded-full bg-blue-600 hover:bg-blue-700 text-white font-semibold shadow hover:opacity-95 focus:outline-none focus:ring-2 focus:ring-blue-300">Daftar</button>
                </div>
            </form>
        </div>
    </div>
</x-guest-layout>
