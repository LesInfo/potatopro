<!DOCTYPE html>
<html>
<head>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">

  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Materialize User Cards</title>

  <style>
    /* Estilo opcional para centralizar o título */
    .header-section {
      text-align: center;
      margin-top: 30px;
      margin-bottom: 20px;
    }
    /* Estilo para a imagem de perfil */
    .card-image img {
        height: 150px; /* Altura fixa para as imagens */
        object-fit: cover; /* Garante que a imagem cubra a área sem distorção */
    }
  </style>



</head>

<body>

  <div class="container">

    <div class="header-section">
      <!-- <h4>👥 Usuários</h4> -->

    </div>

    <div class="row">
        <div class="col s12">
            <div class="row">
              <div class="input-field col s12">
                <i class="material-icons prefix">search</i>
                <input type="text" id="autocomplete-input" class="autocomplete">
                <label for="autocomplete-input">Buscar usuários</label>
              </div>
            </div>
          </div>

      <div class="col s12 m6 l4"> <div class="card hoverable" >
          <div class="card-image">

            <img src="/images/batman.jpg" alt="Imagem do Administrador">
            <span class="card-title">**João Silva**</span>
          </div>
          <div class="card-content">
            <p><i class="material-icons tiny left">email</i> **Email:** joao.silva@exemplo.com</p>
            <p><i class="material-icons tiny left">work</i> **Função:** Administrador Sênior</p>
            <p><i class="material-icons tiny left">access_time</i> **Último Acesso:** 1 hora atrás</p>
          </div>
          <div class="card-action">
            <a href="#modal-editar-usuario"
            class="blue-text text-darken-4 modal-trigger btn-editar"
            data-id="123"
            data-nome="João Silva"
            data-email="joao.silva@exemplo.com"
            data-funcao="Administrador Sênior">
                Editar
           </a>
           <a href="#" class="red-text">Remover</a>
          </div>
        </div>
      </div>

      <div class="col s12 m6 l4"> <div class="card hoverable">
          <div class="card-image">
            <img src="/images/flash.jpg" alt="Imagem do Administrador">
            <span class="card-title">**João Silva**</span>
          </div>
          <div class="card-content">
            <p><i class="material-icons tiny left">email</i> **Email:** joao.silva@exemplo.com</p>
            <p><i class="material-icons tiny left">work</i> **Função:** Administrador Sênior</p>
            <p><i class="material-icons tiny left">access_time</i> **Último Acesso:** 1 hora atrás</p>
          </div>
          <div class="card-action">
            <a href="#" class="blue-text text-darken-4">Editar</a>
            <a href="#" class="red-text">Remover</a>
          </div>
        </div>
      </div>

      <div class="col s12 m6 l4"> <div class="card hoverable">
          <div class="card-image">
            <img src="/images/ironman.jpg" alt="Imagem do Administrador">
            <span class="card-title">**João Silva**</span>
          </div>
          <div class="card-content">
            <p><i class="material-icons tiny left">email</i> **Email:** joao.silva@exemplo.com</p>
            <p><i class="material-icons tiny left">work</i> **Função:** Administrador Sênior</p>
            <p><i class="material-icons tiny left">access_time</i> **Último Acesso:** 1 hora atrás</p>
          </div>
          <div class="card-action">
            <a href="#" class="blue-text text-darken-4">Editar</a>
            <a href="#" class="red-text">Remover</a>
          </div>
        </div>
      </div>

        <div class="col s12 m6 l4"> <div class="card hoverable">
          <div class="card-image">
            <img src="/images/spider.jpg" alt="Imagem do Administrador">
            <span class="card-title">**João Silva**</span>
          </div>
          <div class="card-content">
            <p><i class="material-icons tiny left">email</i> **Email:** joao.silva@exemplo.com</p>
            <p><i class="material-icons tiny left">work</i> **Função:** Administrador Sênior</p>
            <p><i class="material-icons tiny left">access_time</i> **Último Acesso:** 1 hora atrás</p>
          </div>
          <div class="card-action">
            <a href="#" class="blue-text text-darken-4">Editar</a>
            <a href="#" class="red-text">Remover</a>
          </div>
        </div>
      </div>

      </div>

    </div>

    <div class="fixed-bottom-menu">
        <a class="btn-floating btn-large waves-effect waves-light blue" href="{{ route('home.home') }}"><i class="material-icons">home</i></a>

    </div>

        <!-- MODAL DE EDIÇÃO DO USUÁRIO -->
<div id="modal-editar-usuario" class="modal modal-fixed-footer">
    <div class="modal-content">

        <h5 class="blue-text text-darken-2">
            <i class="material-icons left">edit</i> Editar Usuário
        </h5>

        <div class="row">
            <form id="formEditarUsuario" method="POST" action="">
                @csrf
                @method('PUT')

                <input type="hidden" id="edit_id" name="id">

                <div class="input-field col s12">
                    <input id="edit_nome" name="nome" type="text" class="validate" required>
                    <label for="edit_nome">Nome</label>
                </div>

                <div class="input-field col s12">
                    <input id="edit_email" name="email" type="email" class="validate" required>
                    <label for="edit_email">E-mail</label>
                </div>

                <div class="input-field col s12">
                    <input id="edit_funcao" name="funcao" type="text">
                    <label for="edit_funcao">Função</label>
                </div>

            </form>
        </div>
    </div>

    <div class="modal-footer">

        <a class="waves-effect waves-light btn-large red" href="{{ route('usuarios.main') }}" role="button">Cancelar</a>
        <a type="submit" form="formEditarUsuario" class="waves-effect waves-light btn-large green" role="button"
        onclick="M.toast({html: 'Salvo com Sucesso!'})">Salvar

       </div>

</div>
</div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Inicializa os modais
            var modals = document.querySelectorAll('.modal');
            M.Modal.init(modals);

            // Ação ao clicar em "Editar"
            document.querySelectorAll('.btn-editar').forEach(btn => {

                btn.addEventListener('click', function () {

                    // Carrega os dados do card
                    document.getElementById('edit_id').value    = this.dataset.id;
                    document.getElementById('edit_nome').value  = this.dataset.nome;
                    document.getElementById('edit_email').value = this.dataset.email;
                    document.getElementById('edit_funcao').value = this.dataset.funcao;

                    // Atualiza URL do form (ex: /usuarios/123)
                    document.getElementById('formEditarUsuario')
                            .action = "/usuarios/" + this.dataset.id;

                    // Atualiza labels do Materialize
                    M.updateTextFields();
                });
            });
        });
        </script>

  <script src="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/js/materialize.min.js"></script>
  <script src="/js/app.js"></script>

</body>
</html>
