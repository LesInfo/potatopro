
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
    <li><a href="{{ route('cultivares.main') }}" class="waves-effect">Cultivares</a></li>
    <li><a href="{{ route('localidades.main') }}" class="waves-effect">Localidades</a></li>
    <li><a href="{{ route('funcionarios.main') }}" class="waves-effect">Funcionários</a></li>
    <li><a href="{{ route('colheitas.main') }}" class="waves-effect">Colheitas</a></li>
    <li class="no-padding">
        <ul class="collapsible collapsible-accordion">
            <li>
                <a class="collapsible-header waves-effect" style="padding: 0 32px;">
                    Logística <i class="material-icons right" style="margin-right:0;">arrow_drop_down</i>
                </a>
                <div class="collapsible-body">
                    <ul>
                        <li>
                            <a href="{{ route('logisticas.main') }}" class="waves-effect" style="padding-left: 50px;">
                                <i class="material-icons tiny">assignment</i>Lançamentos
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('veiculos.main') }}" class="waves-effect" style="padding-left: 50px;">
                                <i class="material-icons tiny">directions_bus</i>Cadastro de Veículos
                            </a>
                        </li>
                    </ul>
                </div>
            </li>
        </ul>
    </li>

    <li><a href="{{ route('logisticas.main') }}" class="waves-effect">Logística</a></li>
    <li><a href="{{ route('relatorios.main') }}" class="waves-effect">Relatórios Gerenciais</a></li>


    <li><div class="divider"></div></li>
   <!-- <li><a href="#!" class="waves-effect"><i class="material-icons">cloud</i>Web-Service</a></li>
    <li><a href="#!" class="waves-effect">Blog</a></li>
    <li><div class="divider"></div></li>
    <li><a class="subheader">Configurações</a></li>
    <li><a href="#!" class="waves-effect">Perfil</a></li> !-->
    <li><a class="sidenav-close" href="#!">Fechar Menu</a></li> </ul>

  <div class="container" style="padding: 20px;">

  </div>

<script src="{{asset('js/materialize.min.js')}}"></script>
<script src="{{asset('js/app.js')}}"></script>


