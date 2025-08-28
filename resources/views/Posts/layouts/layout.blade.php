<!DOCTYPE html>
<html>
<head>
    <title>
        @yield('title')
    </title>
    {{-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet"> --}}
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
</head>
<body>
    <div class="ccontainer m-5">
        @auth
        <div class="row justify-content-end">
            <form action="{{ route('users.logout') }}" method="POST">
                @csrf
                <button class="btn btn-dark" type="submit">Logout</button>
            </form>
        </div>
        @endauth
        @yield('content')

        <script src="{{ asset('js/bootstrap.min.js') }}">

        </script>
    </div>
</body>
</html>
