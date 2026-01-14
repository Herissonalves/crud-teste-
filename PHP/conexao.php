<?php

$host ="localhost";
$user = "root";
$passwd = "";
$bd_name = "";

//aqui  conecta

$conexao = mysqli_connect($host, $user, $passwd, $bd_name);

if ( $conexao ) {
    Echo ' Conectou';
} 
else {
    echo'Erro'; 
}

?>
