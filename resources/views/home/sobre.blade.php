
    @extends('layouts.app')

    @section('content')
    <div class="container">

        <h4 class="center-align blue-text text-darken-2">Sobre</h4>
        <div class="card">
            <div class="card-content">
                <p>
                    O sistema <strong>Potato-Pro</strong> foi desenvolvido para auxiliar no
                    gerenciamento da colheita de batatas, pessoas, produção e outras funcionalidades.
                </p>

                <p class="mt-2">
                    Conforme este projeto evolua, novas funcionalidades serão
                    adicionadas conforme a necessidade do usuário.
                </p>
            </div>
        </div>
        <div class="fixed-bottom-menu">
            <a href="{{ route('home.home')}}">
                <i class="material-icons center">home</i>
            </a>
        </div>

    </div>
    @endsection
