@extends('layouts.app')

@section('content')
    <div class="">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h1 class="text-2xl font-semibold mb-2">Dashboard</h1>
            <p class="text-gray-700">Selamat datang, {{ Auth::user()->name ?? 'Pengguna' }}! Anda berhasil login.</p>
        </div>
        <div class="mt-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-4">
                <div class="p-3 bg-blue-50 rounded-md">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Produk</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ \App\Models\Product::count() }}</p>
                </div>
            </div>

            <div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 flex items-center gap-4">
                <div class="p-3 bg-green-50 rounded-md">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h8m-8 6h16" />
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-500">Total Kategori</p>
                    <p class="text-2xl font-semibold text-gray-900">{{ \App\Models\Category::count() }}</p>
                </div>
            </div>
        </div>
    </div>
@endsection
