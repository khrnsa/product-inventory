<aside class="w-64 bg-white border-r h-screen sticky top-0">
    <div class="flex flex-col h-full p-4">
        <nav class="flex-1">
            <ul class="space-y-1">
                <li>
                    @php $active = request()->routeIs('dashboard'); @endphp
                    <a href="{{ route('dashboard') }}" aria-current="{{ $active ? 'page' : '' }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ $active ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9.5L12 3l9 6.5V20a1 1 0 01-1 1h-5v-6H9v6H4a1 1 0 01-1-1V9.5z"/></svg>
                        <span>Dashboard</span>
                    </a>
                </li>

                <li>
                    @php $active = request()->routeIs('categories.*'); @endphp
                    <a href="{{ route('categories.index') }}" aria-current="{{ $active ? 'page' : '' }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ $active ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                        <span>Kategori</span>
                    </a>
                </li>

                <li>
                    @php $active = request()->routeIs('products.*'); @endphp
                    <a href="{{ route('products.index') }}" aria-current="{{ $active ? 'page' : '' }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium transition-colors {{ $active ? 'bg-blue-50 text-blue-600' : 'text-gray-700 hover:bg-gray-100' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V7a2 2 0 00-2-2h-4V3H10v2H6a2 2 0 00-2 2v6m16 0v4a2 2 0 01-2 2h-4v2H10v-2H6a2 2 0 01-2-2v-4"/></svg>
                        <span>Produk</span>
                    </a>
                </li>
            </ul>
        </nav>

        <div class="mt-4">
            <a href="{{ route('profile.edit') }}" class="flex items-center gap-3 px-3 py-2 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-100">
                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A9 9 0 1118.88 6.196M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                <span>Profil</span>
            </a>
        </div>
    </div>
</aside>
