<?php
//Inicia sessao
session_start();
//Destroi a sessao
session_destroy();

//volta para a tela de login
header("location:../index.php");

//fecha o banco
mysqli_close($conexao);
?>