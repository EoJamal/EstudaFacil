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



<body>
    <?php
    $id_Disciplina = $_GET['Id_Disciplina'];
    ?>

    <div class="container full-screen-container">
        <div class="content-box text-center">
            <h4 class="text-center">Deseja realmente deletar a Disciplina?</h4>
            <p class="text-center">
                <a href="deletarDisciplina.php?Id_Disciplina=<?php echo $_GET['Id_Disciplina']; ?>&confirma=s" class="btn btn-danger">Sim</a>
                <a href="telaDisciplinasCadastradas.php" class="btn btn-success">Não</a>
            </p>
        </div>
    </div>
</body>

</html>
<?php
//Verifica se há a Id_Disciplina e o confirma
if (isset($_GET['Id_Disciplina']) && isset($_GET['confirma'])) {
    //Abre o BDw


    include_once("../Conexao/conexao.php");
    //Instrução SQL para desativar o aluno
    $sql1 = "
    DELETE FROM Disciplina
    WHERE Id_Disciplina = {$_GET['Id_Disciplina']};
    ";

    $sql2 = "
    DELETE FROM Pergunta
    WHERE Id_Disciplina = {$_GET['Id_Disciplina']};
    ";

    $sql3 = "
    DELETE FROM Material_Didatico
    WHERE Id_Disciplina = {$_GET['Id_Disciplina']};
    ";

    $sql4 = "
    DELETE r
    FROM Resposta r
    INNER JOIN Pergunta p ON p.Id_Pergunta = r.Id_Pergunta
    INNER JOIN Disciplina d ON d.Id_Disciplina = p.Id_Disciplina
    WHERE d.Id_Disciplina = {$_GET['Id_Disciplina']};
    ";

    //Executa a instrução SQL
    mysqli_query($conexao, $sql4);
    mysqli_query($conexao, $sql3);
    mysqli_query($conexao, $sql2);
    mysqli_query($conexao, $sql1);
    //Fecha o BD
    mysqli_close($conexao);
    //Volta para a página anterior
    header("location:../TelaAdm/telaDisciplinasCadastradas.php");
}
?>