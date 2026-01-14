<?php 
session_start();
require 'conexao.php';
?>


<!doctype html>
<html lang="Pt-br">

<head>
  <title>Cadastro de Clientes </title>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css"
    integrity="sha384-ggOyR0iXCbMQv3Xipma34MD+dH/1fQ784/j6cY/iJTQUOhcWr7x9JvoRxT2MZw1T" crossorigin="anonymous">


</head>

<body>
  <?php include('navbar.php'); ?>
  <div class="container mt-4">
    <?php include ('mensagem.php'); ?>
    <div class="row">
      <div class="col-md-12">
        <div class="card">
          <div class=card-header>
            <h4>Lista de Usuarios
              <a href="Usuario-create.php" class="btn btn-primary float-right"> Adicionar usuário </a>
            </h4>
            <div>
              <div class="card-body">
                <table class="table table-bordered table-striped">
                  <thead>
                    <tr>
                      <th>id</th>
                      <th>Nome</th>
                      <th>Email</th>
                      <th>Data de Nascimento </th>
                      <th>Ações</th>
                    </tr>

                  </thead>
                  <tbody>
                 
                    <tr>
                      <td> 1 </td>
                      <td> Fred</td>
                      <td>@1</td>
                      <td>11/11/11</td>
                      <td>
                        <a href="usuario-view.php $id=<?=$usuario ?>" class="btn btn-secondary btn-sm">Visualizar </a>
                        <a href="" class="btn btn-success btn-sm">Editar </a>
                        <form action="" method="POST" Class="d-inline">
                          <button type="submit" name="delete_usuario" value="1" class="btn btn-danger btn-sm">
                            Excluir
                          </button>
                        </form>

                  </tbody>
                </table>
              </div>

              <!-- Optional JavaScript -->
              <!-- jQuery first, then Popper.js, then Bootstrap JS -->
              <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"
                integrity="sha384-q8i/X+965DzO0rT7abK41JStQIAqVgRVzpbzo5smXKp4YfRvH+8abtTE1Pi6jizo"
                crossorigin="anonymous"></script>
              <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"
                integrity="sha384-UO2eT0CpHqdSJQ6hJty5KVphtPhzWj9WO1clHTMGa3JDZwrnQq4sF86dIHNDz0W1"
                crossorigin="anonymous"></script>
              <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"
                integrity="sha384-JjSmVgyd0p3pXB1rRibZUAYoIIy6OrQ6VrjIEaFf/nJGzIxFDsf4x0xIM+B07jRM"
                crossorigin="anonymous"></script>
</body>

</html>