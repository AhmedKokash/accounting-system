<!doctype html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>@yield('title', 'Laravel')</title>
        <link rel="stylesheet" href="{{ asset('css/app-dark.css') }}">
    </head>
    <body class="dark rtl">
        <div class="container-fluid">
            @yield('content')
        </div>
    </body>
</html>
