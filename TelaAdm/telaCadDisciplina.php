<?php
// Inclui arquivo de protecao que verifica se e o que administrador esta  logado
include_once("../Login/protegeAdm.php");

?>

<!DOCTYPE html>
<html lang='pt-br'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr' crossorigin='anonymous'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
    <link rel='stylesheet' href='../css/styles.css'>
    <title>Estuda Fácil - Tela de Cadastrar Disciplina</title>
</head>

<?php
// Conexão com o banco de dados
include_once('../Conexao/conexao.php');

// Se enviou o formulário, faz o Insert
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = $_POST['nome'];

    //Instrucao  SQl que busca usuarios
    $sqlInsert = "INSERT INTO Disciplina VALUES
                    (null, '$nome');";

    //Executa a instrucao SQL
    if (mysqli_query($conexao, $sqlInsert)) {
        header("location:../TelaAdm/telaDisciplinasCadastradas.php");
    } else {
        //Se não retorna nada, aparare alerta
        echo "<div class='alert alert-danger'>Erro ao cadastrar: " . mysqli_error($conexao) . "</div>";
    }
}
?>

<body>
    <div class='containerPai'>

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");
        ?>

        <div class='telaGeral'>

            <div class="filtro">
                <a href="../TelaAdm/telaDisciplinasCadastradas.php" class="voltar" style="align-self: 
            start; margin: 20px;     ">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class='editarPerfil ' style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; ">
                <h1 style="margin: 0;">Cadastrar Disciplina</h1>


                <form method="POST" action="telaCadDisciplina.php">
                    <div class='form-group'>
                        <label for='nome' class='form-label'>Nome:</label>
                        <input type='text' class='form-control' id='nome' name='nome' placeholder='Nome da Disciplina' required>
                    </div>
                    <button type='submit'>Cadastrar</button>
                </form>
            </div>

        </div>
    </div>
</body>
</html>