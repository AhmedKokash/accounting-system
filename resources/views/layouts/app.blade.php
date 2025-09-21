<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <link rel="icon" href="favicon.ico">
    <title>@yield('title', env('APP_NAME'))</title>

    @include('layouts.partials.styles')
    <link rel="stylesheet" href="{{ asset('css/app-dark.css') }}" id="darkTheme">
</head>

<body class="vertical dark rtl">
    <div class="wrapper">

        @include('layouts.partials.header')

        @include('layouts.partials.sidebar')


        <main role="main" class="main-content">
            <div class="container-fluid">
                <div class="row justify-content-center">
                    <div class="col-12">
                        <div class="row align-items-center mb-2">
                            <div class="col">
                                <h2 class="h5 page-title">@yield('title', env('APP_NAME'))</h2>
                            </div>
                        </div>


                        <div class="row">
                            @yield('content')
                        </div> <!-- .row -->
                    </div> <!-- .col-12 -->
                </div> <!-- .row -->
            </div> <!-- .container-fluid -->
        </main> <!-- main -->
    </div> <!-- .wrapper -->

    @include('layouts.partials.scripts')
</body>

</html>
