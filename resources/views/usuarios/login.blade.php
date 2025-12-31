<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/materialize/1.0.0/css/materialize.min.css">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Login</title>
</head>
<body>

  <!-- MODAL LOGIN DO USUÁRIO -->
<div id="modal-login-usuario" class="modal modal-fixed-footer">
    <div class="modal-content">

        <h5 class="blue-text text-darken-2">
            <i class="material-icons left"></i> Acesso ao Sistema
        </h5>

        <div class="row">
            <form method="POST" action="{{ route('usuarios.login') }}">

                @csrf
                @method('PUT')

                <input type="hidden" id="edit_id" name="id">

                <div class="input-field col s12">
                    <input id="edit_email" name="email" type="email" class="validate" required>
                    <label for="edit_email">E-mail</label>
                </div>

                <div class="input-field col s12">
                    <input id="edit_Senha" name="funcao" type="password">
                    <label for="edit_Senha">Senha</label>
                </div>

            </form>
        </div>
    </div>

       <div class="modal-footer">

        <a class="waves-effect waves-light btn-large red" href="{{ route('usuarios.main') }}" role="button">Cancelar</a>
        <a type="submit" form="formEditarUsuario" class="waves-effect waves-light btn-large green" role="button"
        onclick="M.toast({html: 'Salvo com Sucesso!'})">Salvar</a>

       </div>
</div>


</body>

</body>
</html>
