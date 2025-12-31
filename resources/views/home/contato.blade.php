@extends('layouts.app')

@section('content')
<div class="container">

    <h4 class="center-align blue-text text-darken-2">Contato</h4>

    <div class="card">
        <div class="card-content">

            <p class="mb-3">
                Entre em contato para suporte, sugestões ou melhorias no sistema.
            </p>

            <ul class="collection">
                <li class="collection-item">
                    <i class="material-icons left blue-text">email</i>
                    <strong>Email:</strong> arildo.antonio.les@gmail.com
                </li>

                <li class="collection-item">
                    <i class="material-icons left blue-text">phone</i>
                    <strong>Telefone:</strong> (00) 00000-0000
                </li>

                <li class="collection-item">
                    <i class="material-icons left blue-text">build</i>
                    <strong>Suporte Técnico:</strong> Via WhatsApp ou email.
                </li>
            </ul>

        </div>
    </div>
    <div class="fixed-bottom-menu">
        <a href="{{ route('home.home') }}">
            <i class="material-icons left">home</i>
        </a>
    </div>

</div>
@endsection
