<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') | Blog Admin</title>

    {{-- SB Admin 2 core CSS --}}
    <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link href="{{ asset('css/sb-admin-2.min.css') }}" rel="stylesheet">

    {{-- Optional: custom CSS --}}
    <style>
        body { background-color: #f8f9fc; }
    </style>
</head>
<body id="page-top">

    <div id="wrapper">
        @include('layouts.sidebar') {{-- optional --}}
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                @include('layouts.topbar') {{-- optional --}}
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </div>
    </div>

    {{-- SB Admin 2 core JS --}}
    <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
    <script src="{{ asset('js/sb-admin-2.min.js') }}"></script>

    {{-- Optional: custom JS --}}
    @stack('scripts')
</body>
</html>
