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


</head>

<nav class="light-blue darken-4">

    <div class="nav-wrapper">

        <a href="#!" class="brand-logo center">Potato-Pro</a>


            <!--
            <div class="container">
                <div class="input-field">
                    <input id="search-input" type="text" class="validate">
                    <label for="search-input">Buscar Registros</label>
                    <i class="material-icons prefix">search</i>
                </div>


                <ul class="collection with-header" id="registros-list">
                    <li class="collection-header"><h4>Lista de Itens</h4></li>
                    <li class="collection-item">Registro Alpha</li>
                    <li class="collection-item">Item Beta</li>
                    <li class="collection-item">Exemplo Gamma</li>
                    <li class="collection-item">Registro Delta</li>
                    <li class="collection-item">Outro Registro</li>
                </ul>
            </div>-->

        </span>


         <!-- <span class="brand-logo center">POTATO-PRO
            <img src="/images/logo-main.png" class="responsive-img">
        </span> !-->

      <a href="#" data-target="slide-out" class="sidenav-trigger"><i class="material-icons">menu</i></a>

      <ul id="nav-mobile" class="right hide-on-med-and-down">
       <!-- <li><a href="#"><i class="material-icons center">home</i>Início</a></li>
        <li><a href="#"><i class="material-icons center">info</i>Sobre</a></li>
        <li><a href="#"><i class="material-icons left">phone</i>Contato</a></li>-->
      </ul>
    </div>
  </nav>

 <ul id="slide-out" class="sidenav">
    <li>
      <div class="user-view">
        <div class="background">

        </div>
        <a href="#user"><img class="circle" src="images/usuario.png"></a>
         @include('usuarios.perfil')
         <li><div class="divider"></div></li>
      </div>
    </li>
    <li><a href="{{ route('usuarios.main') }}" class="waves-effect">Usuários</a></li>
    <li><a href="#!" class="waves-effect">Produtores</a></li>
    <li><a href="{{ route('cultivares.main') }}" class="waves-effect">Cultivares</a></li>
    <li><div class="divider"></div></li>
   <!-- <li><a href="#!" class="waves-effect"><i class="material-icons">cloud</i>Web-Service</a></li>
    <li><a href="#!" class="waves-effect">Blog</a></li>
    <li><div class="divider"></div></li>
    <li><a class="subheader">Configurações</a></li>
    <li><a href="#!" class="waves-effect">Perfil</a></li> !-->
    <li><a class="sidenav-close" href="#!">Fechar Menu</a></li> </ul>

  <div class="container" style="padding: 20px;">

  </div>


  <script rel="stylesheet" href="{{ asset('css/materialize.min.css') }}">

  </script>

  <script src="{{asset('js/materialize.min.js')}}"></script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Pega o elemento 'slide-out' e inicializa o Sidenav
      var elems = document.querySelectorAll('.sidenav');
      var instances = M.Sidenav.init(elems, {});
      // O segundo argumento é para opções (ex: 'edge', 'draggable', etc.)
    });
  </script>
