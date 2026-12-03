<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <meta name="csrf-token"
          content="{{ csrf_token() }}">

    <title>@yield('title', 'Library System') - LibraFlow</title>

    @include('partials.styles')
    @stack('styles')
</head>

<body>

    @auth
        <div class="app-shell">

            @include('partials.sidebar')

            <main class="main">

                @include('partials.navbar')

                <div class="container">

                    @include('partials.alerts')

                    @yield('content')

                </div>

            </main>

        </div>
    @else
        <div class="guest-container">

            @yield('content')

        </div>
    @endauth

    @include('partials.scripts')

    @stack('scripts')

</body>

</html>
