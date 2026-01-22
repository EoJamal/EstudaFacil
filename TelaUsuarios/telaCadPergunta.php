<?php
include_once("../Login/protegeTela.php");
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <title>Estuda Fácil - Deletar Disciplina</title>
    <style>
        body {
            background-color: #3e5478;
        }

        /* Estilo personalizado para garantir a centralização vertical e horizontal */
        .full-screen-container {
            height: 100vh;
            /* Ocupa toda a altura da tela */
            display: flex;
            justify-content: center;
            /* Centraliza horizontalmente */
            align-items: center;
            /* Centraliza verticalmente */
        }

        /* Estilo para a div do conteúdo */
        .content-box {
            background-color: #b8f0e9;
            /* Fundo branco */
            padding: 30px;
            /* Espaçamento interno */
            border-radius: 15px;
            /* Cantos arredondados */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            /* Sombra suave */
            width: 100%;
            /* Para garantir que ocupe toda a largura disponível */
            max-width: 500px;
            /* Limita a largura máxima da div */
        }
    </style>
</head>

<?php
// Conexão com o banco de dados
include_once("../Conexao/conexao.php");

// Processamento do formulário de pergunta
// Verifica se foram enviados assunto e disciplina
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    //Lendo os campos do formulário
    $assunto = $_POST['assunto'];
    $disciplina = $_POST['disciplina'];

    //Instrucao SQL que cadastra a pergunta
    $sql = "INSERT INTO Pergunta VALUES
        (null, '$assunto', $disciplina, '{$_SESSION['id']}');";

    // Insere nova pergunta no banco de dados
    mysqli_query($conexao, $sql);
}
?>

<body>

    <div class="container full-screen-container">
        <div class="content-box text-center">
            <h4 class="text-center">Pergunta cadastrada com sucesso </h4>
            <p class="text-center">
                <a href="../TelaUsuarios/telaForum.php" class="btn btn-success">Ok</a>
            </p>
        </div>
    </div>
</body>
</html>