<?php
// Inclui arquivo de proteção que verifica se usuário está logado
include_once("../Login/protegeTela.php");

// Armazena ID da disciplina na sessão
$_SESSION['Id_Disciplina'] = $_GET['Id_Disciplina'];
$idDisciplina = $_SESSION['Id_Disciplina'];
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Estuda Fácil - Tela de Materiais Didáticos</title>
</head>

<body>
    <div class="containerPai">

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");

        // Inclui arquivo de conexão com banco de dados
        include_once("../Conexao/conexao.php");

        $idDisciplina = $_GET['Id_Disciplina'];

        // Busca o nome da disciplina no banco
        $sqlNome = "select Nome from Disciplina where Id_Disciplina = $idDisciplina";
        $resultadoNome = mysqli_query($conexao, $sqlNome);
        $nomesDisc = mysqli_fetch_assoc($resultadoNome);
        ?>


        <div class="telaGeral">

            <div class="filtro">
                <a href="../TelaUsuarios/telaDisciplinasMaterial.php" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class="telaPrincipal">
                <h2>Quer fazer upload de um novo material?</h2>
                <a href="telaCadMaterial.php"><button style="background-color: #c9f6f1; color: black">clique aqui</button></a>

                <br>

                <h1>Materiais Disponíveis de <?php echo $nomesDisc['Nome']; ?></h1>
                <hr>
                <div class="divPergunta-Tutor classeMedia420" style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;  ">
                    <?php

                    include_once("../Conexao/conexao.php");

                    // instrucao SQL para buscar materiais e seus autores
                    $sql = "SELECT md.*, u.Nome FROM Material_Didatico md
                         INNER JOIN Usuario u ON md.Id_Usuario = u.Id_Usuario
                         WHERE md.Id_Disciplina = $idDisciplina";
                    $resultado = mysqli_query($conexao, $sql);

                    // Verifica se existem materiais
                    if (mysqli_num_rows($resultado) == 0) {
                        echo "<div class='alert alert-info'>Nenhum material cadastrado para esta disciplina.</div>";
                    } else {
                        // Loop para exibir cada material em um card
                        while ($infoMaterial = mysqli_fetch_assoc($resultado)) {
                            echo "
                                <div class='card classeMedia420' style='width: 18rem;'>
                                    <div class='card-body'>
                                        <p class='card-text'>Assunto: {$infoMaterial['Assunto']}</p>
                                    </div>
                                    <ul class='list-group list-group-flush'>
                                    <li class='list-group-item'>Link: {$infoMaterial['link']}</li>
                                    <li class='list-group-item'>Publicado por: {$infoMaterial['Nome']}</li>
                                    <li class='list-group-item'>Palavras chaves por: {$infoMaterial['PalavraChave1']}, {$infoMaterial['PalavraChave2']} e {$infoMaterial['PalavraChave3']}</li>
                                    <li class='list-group-item'><a href='instalaMaterial.php?Id_Material={$infoMaterial['Id_Material']}'><button>Download</button></a></li>
                                    </ul>
                                </div>
                            ";
                        }
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>