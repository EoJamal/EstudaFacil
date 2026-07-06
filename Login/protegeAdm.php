<?php
//Protege a página do admin
session_start();
if(!isset($_SESSION['id']) || $_SESSION['perfil'] != "ADM")
{
    header("location:../index.php");
}
?>