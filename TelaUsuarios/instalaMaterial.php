<?php
// Inclui arquivo de proteção que verifica se usuário está logado
include_once("../Conexao/conexao.php");

// Inclui arquivo de proteção que verifica se usuário está logado
include_once("../Login/protegeTela.php");
$_SESSION['Id_Material'] = $_GET['Id_Material'];
$idMaterial = $_SESSION['Id_Material'];



//Instrucao SQL de arquivo do material didatico
$sql2 = "SELECT arquivo FROM Material_Didatico
        WHERE Id_Material = $idMaterial";

//Executa a instrucao
$nomeMaterial = mysqli_query($conexao, $sql2);
//Guarda a informacao
$material = mysqli_fetch_assoc($nomeMaterial);

//guarda o nome
$arquivo_name = $material['arquivo'];
// Caminho completo para o arquivo no servidor
$arquivo_path = '../arquivos/' . $arquivo_name;

// Garante que o arquivo existe
if (file_exists($arquivo_path)) {
    // Define o tipo de conteúdo e o nome do arquivo
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . basename($arquivo_path) . '"');
    header('Content-Length: ' . filesize($arquivo_path));

    //instala o material
    readfile($arquivo_path);
    exit;
} else {
    //mensagem de erro
    echo "Arquivo não encontrado.";
    echo $arquivo_path;

    echo "<br>$arquivo_name";
}
?>
