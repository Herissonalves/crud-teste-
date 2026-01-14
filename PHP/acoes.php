<?php                       
session_start();
require 'conexao.php';


if (isset($_POST['create_usuario'])) {
$nome= mysqli_real_escape_string ($conexao, trim($_POST ['nome']));
$email= mysqli_real_escape_string ($conexao, trim($_POST ['email']));
$data_nascimento = mysqli_real_escape_string ($conexao, trim($_POST ['data_nascimento']));
$senha = isset($_POST [ 'senha']) ? mysqli_real_escape_string ($conexao, trim($_POST ['senha'])) : '';

$sql = "INSERT INTO usuarios (nome,email, data_nascimento,senha) VALUES ('$nome' , '$email', '$data_nacimento', '$senha')";

mysqli_query ($conexao, $sql);
if(mysqli_affected_rows($conexao)>0) {
    $_SESSION ['mensagem'] = 'Usuário criado com sucesso';
    header ('location: index.php');
    exit;
}
else{
        $_SESSION ['mensagem'] = 'Usuário não foi criado';

    header('location: index.php');    exit;

}

}

?>