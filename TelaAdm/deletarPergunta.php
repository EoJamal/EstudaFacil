<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="css/style.css">
    <title>Estuda Fácil - Deletar Pergunta</title>
    <style>
        body{
            background-color: #3e5478;
        }

        /* Estilo personalizado para garantir a centralização vertical e horizontal */
        .full-screen-container {
            height: 100vh; /* Ocupa toda a altura da tela */
            display: flex;
            justify-content: center; /* Centraliza horizontalmente */
            align-items: center; /* Centraliza verticalmente */
        }
        
        /* Estilo para a div do conteúdo */
        .content-box {
            background-color: #b8f0e9; /* Fundo branco */
            padding: 30px; /* Espaçamento interno */
            border-radius: 15px; /* Cantos arredondados */
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Sombra suave */
            width: 100%; /* Para garantir que ocupe toda a largura disponível */
            max-width: 500px; /* Limita a largura máxima da div */
        }
    </style>
</head>



<body>
    <?php
    $idPergunta = $_GET['Id_Pergunta'];
    ?>

    <div class="container full-screen-container">
        <div class="content-box text-center">
            <h4 class="text-center">Deseja realmente deletar a pergunta?</h4>
            <p class="text-center">
                <a href="deletarPergunta.php?Id_Pergunta=<?php echo $_GET['Id_Pergunta']; ?>&confirma=s" class="btn btn-danger">Sim</a>
                <a href="../TelaAdm/telaPerguntasCadastradas.php" class="btn btn-success">Não</a>
            </p>
        </div>
    </div>
</body>

</html>

<?php
//Verifica se há a Id_Pergunta e o confirma
if (isset($_GET['Id_Pergunta']) && isset($_GET['confirma'])) {
    //Abre o BD


    include_once("../Conexao/conexao.php");
    //Instrução SQL para deletar a disciplina
    $sql1 = "
        DELETE FROM Pergunta
        WHERE Id_Pergunta = {$_GET['Id_Pergunta']};
    ";

    $sql2 = "
        DELETE FROM Resposta
        WHERE Id_Pergunta = {$_GET['Id_Pergunta']};
    ";

    //Executa a instrução SQL
    mysqli_query($conexao, $sql1);
    mysqli_query($conexao, $sql2);
    //Fecha o BD
    mysqli_close($conexao);
    //Volta para a página anterior
    header("location:../TelaAdm/telaPerguntasCadastradas.php");
}

?>