<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistema')</title>

    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <!--<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">-->
    <link rel="stylesheet" href="{{ asset('css/materialize.min.css') }}">

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">

    <link rel="stylesheet" href="{{ asset('css/materialdesignicons.min.css') }}">



</head>

<body>
    @include('partials.header')
    @include('partials.navbar')


    <main class="container">
         @yield('content')

    </main>

    <!-- Modal Trigger -->

    @include('partials.footer')

<!--<script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>-->
<script src="{{asset('js/materialize.min.js')}}"></script>

<script src="{{ asset('js/app.js') }}"></script>

</body>
</html>
