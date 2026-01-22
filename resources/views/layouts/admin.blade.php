<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard')</title>
    <link rel="icon" href="{{ asset('images/logoPKK2.png') }}" type="image/png">
    {{-- CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
    /* === MAIN BACKGROUND BLUR === */
    main {
        position: relative;
        min-height: 100%;
        z-index: 1;
    }

    main::before {
        content: "";
        position: absolute;
        inset: 0;

        background-image: url('{{ asset('images/sampul2.jpg') }}');
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;

        opacity: 0.50;
        filter: blur(5px);
        transform: scale(1.1);

        z-index: -1;
        pointer-events: none;
    }
    </style>

    @stack('styles')
</head>

<body>
    <div class="d-flex min-vh-100">

        @include('partials.sidebar')

        <div class="flex-grow-1 p-4 bg-white">
            <header class="mb-4">
                <h4 class="fw-semibold">@yield('page-title')</h4>
            </header>

            <main>
                @yield('content')
            </main>
        </div>

    </div>

    {{-- JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>