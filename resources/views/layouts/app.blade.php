<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>ProdukKu</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Scripts and Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="font-sans antialiased bg-gray-100">

    <div id="app" class="min-h-screen flex flex-col">
        
        @auth
            @include('components.navbar')

            <div class="flex flex-1">
                @include('components.sidebar')

                <main class="flex-1 p-6">
                    @if(session('success'))
                        <script>
                            document.addEventListener('DOMContentLoaded', function () {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Sukses',
                                    text: @json(session('success'))
                                });
                            });
                        </script>
                    @endif

                    @isset($header)
                        <div class="mb-4">
                            {{ $header }}
                        </div>
                    @endisset

                    @isset($slot)
                        {!! $slot !!}
                    @else
                        @yield('content')
                    @endisset
                </main>
            </div>

            @include('components.footer')

        @else
            <div class="min-h-screen">
                @yield('content')
            </div>
        @endauth
        
    </div>

</body>
</html>
