<nav class="bg-white border-b">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16">
            <div class="flex items-center">
                <button id="mobile-menu-button" class="sm:hidden inline-flex items-center justify-center p-2 rounded-md text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500" aria-label="Open main menu" aria-expanded="false">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                <a href="{{ route('dashboard') }}" class="text-lg font-semibold text-gray-800 hover:text-blue-600">ProdukKu</a>
            </div>

            <div class="flex items-center gap-4">
                <div class="hidden sm:flex sm:items-center">
                    <span class="text-sm text-gray-600 mr-4">{{ Auth::user()->name ?? '' }}</span>
                </div>

                <div class="relative">
                    <button id="user-menu-button" class="flex items-center gap-2 rounded-md px-2 py-1 text-sm text-gray-700 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500" aria-expanded="false" aria-haspopup="true">
                        @if(Auth::user() && Auth::user()->avatar)
                            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="avatar" class="h-8 w-8 rounded-full object-cover">
                        @else
                            @php
                                $name = Auth::user()->name ?? '';
                                $initials = trim(collect(explode(' ', $name))->map(fn($p)=>substr($p,0,1))->join('')) ?: 'U';
                            @endphp
                            <div class="h-8 w-8 rounded-full bg-gray-200 flex items-center justify-center text-sm font-medium text-gray-700">{{ $initials }}</div>
                        @endif

                        <svg class="h-4 w-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </button>

                    <div id="user-menu" class="origin-top-right absolute right-0 mt-2 w-48 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 py-1 hidden" role="menu" aria-orientation="vertical" aria-labelledby="user-menu-button">
                        <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100" role="menuitem">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-600 hover:bg-gray-100" role="menuitem">Logout</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function(){
            const mobileBtn = document.getElementById('mobile-menu-button');
            const userBtn = document.getElementById('user-menu-button');
            const userMenu = document.getElementById('user-menu');

            if(mobileBtn){
                mobileBtn.addEventListener('click', function(){
                    // toggle a class on body to show/hide sidebar if your layout supports it
                    document.body.classList.toggle('sidebar-open');
                    const expanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', String(!expanded));
                });
            }

            if(userBtn && userMenu){
                userBtn.addEventListener('click', function(e){
                    e.preventDefault();
                    userMenu.classList.toggle('hidden');
                    const expanded = this.getAttribute('aria-expanded') === 'true';
                    this.setAttribute('aria-expanded', String(!expanded));
                });

                // close when clicking outside
                document.addEventListener('click', function(e){
                    if(!userBtn.contains(e.target) && !userMenu.contains(e.target)){
                        if(!userMenu.classList.contains('hidden')) userMenu.classList.add('hidden');
                        userBtn.setAttribute('aria-expanded', 'false');
                    }
                });
            }
        })();
    </script>
</nav>
