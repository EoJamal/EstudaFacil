<?php 
    //Parametros de conexão
    $servidor = "localhost";
    $usuario = "root";
    $s = "";
    $bd = "estudafacil";

    //Conexao com o BD
    $conexao = mysqli_connect($servidor, $usuario, $s, $bd);
    mysqli_set_charset($conexao, "utf8mb4");

    if (!$conexao){
        die("Falha na conexao com o BD. ". mysqli_connect_error($conexao));
}

?>


 <?php 
//     //Parametros de conexão
//     $servidor = "sql303.infinityfree.com";
//     $usuario = "if0_40321536";
//     $s = "EstudaFacil3B3";
//     $bd = "if0_40321536_estudafacil";

//     //Conexao com o BD
//     $conexao = mysqli_connect($servidor, $usuario, $s, $bd);
//     mysqli_set_charset($conexao, "utf8mb4");

//     if (!$conexao){
//         die("Falha na conexao com o BD. ". mysqli_connect_error($conexao));
// }

 ?>