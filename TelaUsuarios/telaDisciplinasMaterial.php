<?php
// Inicia uma nova sessão ou retoma a sessão existente
include_once("../Login/protegeTela.php");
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
        ?>

        <div class="telaGeral">
            <div class="telaPrincipal">
                <h1>Materiais Disponíveis por disciplina</h1>
                <hr>
                <div class="divPergunta-Tutor " style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center;  ">
                    <?php
                    // Conexão com o banco de dados
                    include_once("../Conexao/conexao.php");

                    //Busca no banco de dados as disciplinas
                    $sql = "SELECT Id_Disciplina, nome FROM Disciplina;";
                    $resultado = mysqli_query($conexao, $sql);

                    //Lista de disciplinas cadastrados
                    if (mysqli_num_rows($resultado) == 0) {
                        echo "<div class='alert alert-info'>Nenhuma disciplina cadastrada.</div>";
                    } else {
                        while ($nomesDisciplinas = mysqli_fetch_assoc($resultado)) {
                            echo "
                                    <div class='card text-center mb-3' style='width:15rem;'>
                                        <div class='card-body' style='background-color: #3e5478;'>
                                            <h3 class='card-title' style='color: white;'>{$nomesDisciplinas['nome']}</h3>
                                            <button><a href='../TelaUsuarios/telaMaterial.php?Id_Disciplina={$nomesDisciplinas['Id_Disciplina']} ' style='color: black;'>Verificar Materiais</a></button>
                                        </div>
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