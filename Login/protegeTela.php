<?php
//Protege a página do admin
session_start();
if(!isset($_SESSION['id']))
{
    header("location:../index.php");
}
?>