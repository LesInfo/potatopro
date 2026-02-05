<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title', 'PotatoPro')</title>

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/materialize.min.css') }}"> <link rel="stylesheet" href="{{ asset('css/app.css') }}">                 <link rel="stylesheet" href="{{ asset('css/materialdesignicons.min.css') }}"> @yield('styles')
</head>

<body>
    {{-- Partials do Sistema --}}
    @include('partials.header')
    @include('partials.navbar')
    @include('partials.msglogo')

    {{-- Conteúdo Principal --}}
    <main class="container">
        @yield('content')
    </main>

    @include('partials.footer')

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="{{ asset('js/materialize.min.js') }}"></script> <script src="{{ asset('js/global.js') }}"></script> <script>
        $(document).ready(function(){
            M.AutoInit();
        });
    </script>

    @yield('scripts')

    @if(session('status_mensagem'))
        <script>
            document.addEventListener('DOMContentLoaded', async function() {
                // 1. Mostra o Toast visual
                M.toast({
                    html: "{{ session('status_mensagem') }}",
                    classes: 'rounded green darken-2',
                    displayLength: 4000
                });

                // 2. Toca o bipe (A função deve estar dentro do seu global.js)
                if (typeof tocarBipe === "function") {
                    tocarBipe(880, 0.1);
                }

                await new Promise(res => setTimeout(res, 500));

                // 3. Sistema de Voz (A função deve estar dentro do seu global.js)
                if (typeof sistemaFala === "function") {
                    sistemaFala("{{ session('status_mensagem') }}");
                }
            });
        </script>
    @endif



</body>
</html>
