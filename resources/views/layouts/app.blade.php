<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('app.name', 'Laravel'))</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- Bootstrap 5 + Icons via CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Tes assets Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .header-logos img { height: 90px; object-fit: contain; }
        @media (max-width: 576px) {
            .header-logos img { height: 64px; }
        }
        .page-title {
            margin:0;
            padding:0;
            font-size:2.8rem;
            line-height:1;
            font-weight:bold;
            font-family:'Trebuchet MS', sans-serif;
            white-space:nowrap;
            text-transform: uppercase;
        }
    </style>
</head>
<body class="bg-light">

    {{-- EN-TÊTE AVEC LOGOS ET TITRE CENTRAL --}}
    <div class="container-fluid px-0" style="padding:0; margin:0;">
        <div class="d-flex justify-content-between align-items-center" style="padding:0; margin:0; height:100px;">
            <img src="{{ asset('images/logo_gie.png') }}" alt="Logo gauche"
                 style="display:block; margin:-15px; padding:10px; height:140%; object-fit:contain;">
            <div class="text-center flex-grow-1">
                <span class="page-title d-block">
                    @yield('page_title')
                </span>
            </div>
            <img src="{{ asset('images/logo_esc.png') }}" alt="Logo droite"
                 style="display:block; margin:10px; padding:0; height:140%; object-fit:contain;">
        </div>
    </div>

    {{-- CONTENU PRINCIPAL --}}
    <main class="container-fluid py-4">
        {{-- Flash messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="container-fluid py-3 text-center text-muted small">
        © {{ date('Y') }} Gendarmerie Nationale — Escadron 1/9 Odienné
    </footer>

    <!-- Bootstrap JS uniquement via CDN (bundle avec Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
