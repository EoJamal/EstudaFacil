<?php
// Inclui arquivo de proteção que verifica se usuário está logado
include_once("../Login/protegeTela.php");

// Armazena ID da disciplina na sessão
$disciplinaMaterial = $_SESSION['Id_Disciplina'];
$idUsuario = $_SESSION['id'];
?>

<!DOCTYPE html>
<html lang='pt-br'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr' crossorigin='anonymous'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
    <link rel='stylesheet' href='../css/styles.css'>
    <title>Estuda Fácil - Tela de Editar Perfil</title>
</head>

<?php
// Inclui arquivo de conexão com banco de dados
include_once('../Conexao/conexao.php');
?>

<body>
    <div class='containerPai'>

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");
        ?>

        <div class='telaGeral'>

            <div class="filtro">
                <a href="../TelaUsuarios/telaMaterial.php?Id_Disciplina=<?php echo $disciplinaMaterial; ?>" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class='editarPerfil' style="display: flex; flex-wrap: wrap; justify-content: center; ">
                <?php

                // Verifica se enviou o formulário, faz o insert
                if ($_SERVER['REQUEST_METHOD'] === 'POST') {

                    $assuntoDisciplina = $_POST['assuntoDisciplina'];
                    $palavraChave1 = $_POST['palavraChave1'];
                    $palavraChave2 = $_POST['palavraChave2'];
                    $palavraChave3 = $_POST['palavraChave3'];
                    $link = $_POST['link'];


                    $_FILES['arquivo']['name'];
                    $tmp_arquivo = $_FILES['arquivo']['tmp_name'];
                    //Pegando o nome do arquivo
                    $nome_arquivo = $_FILES['arquivo']['name'];
                    //Especifica a pasta onde será salva o arquivo
                    $destino = "../arquivos/" . $nome_arquivo;

                    if (move_uploaded_file($tmp_arquivo, $destino)) {
                        //define o nome da arquivo para ser inserido na tabela
                        $arquivo = $nome_arquivo;

                        //instrucao SQL que cadastra o material
                        $sqlInsert = "INSERT INTO Material_Didatico VALUES
                        (null, '$assuntoDisciplina', '$palavraChave1', '$palavraChave2', '$palavraChave3', '$link', '$arquivo', '$idUsuario', '$disciplinaMaterial');";
                        mysqli_query($conexao, $sqlInsert);

                        //Volta à página anterior
                        header("location: ../TelaUsuarios/telaMaterial.php?Id_Disciplina=$disciplinaMaterial");
                    }
                }
                ?>

                <h1>Cadastrar Material</h1>

                <form name="Material" method="POST" action="telaCadMaterial.php" enctype="multipart/form-data">
                    <div class='form-group'>
                        <label for='assuntoDisciplina' class='form-label'>Assunto:</label>
                        <input type='text'  id='assuntoDisciplina' name='assuntoDisciplina' placeholder='Assunto do Material' required>
                    </div>

                    <div class='form-group'>
                        <label for='palavraChave1' class='form-label'>Palavra Chave 1:</label>
                        <input type='text' class='form-control' id='palavraChave1' name='palavraChave1' placeholder='Palavra Chave 1' required>
                    </div>

                    <div class='form-group'>
                        <label for='palavraChave2' class='form-label'>Palavra Chave 2:</label>
                        <input type='text' class='form-control' id='palavraChave2' name='palavraChave2' placeholder='Palavra Chave 2'>
                    </div>

                    <div class='form-group'>
                        <label for='palavraChave3' class='form-label'>Palavra Chave 3:</label>
                        <input type='text' class='form-control' id='palavraChave3' name='palavraChave3' placeholder='Palavra Chave 3'>
                    </div>

                    <div class='form-group'>
                        <label class='form-label'>Link:</label>
                        <input type='text' class='form-control' id='link' name='link' placeholder='Link do Material'>
                    </div>

                    <div class='form-group'>
                        <label class='form-label'>Arquivo:</label>
                        <input type='file' class='form-control' id='arquivo' name='arquivo' required>
                        <p>*É obrigatório enviar um arquivo.</p>
                    </div>
                    <button type='submit'>Salvar Alterações</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>