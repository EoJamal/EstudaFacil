<?php
// Conexão com o banco de dados
include_once("../Conexao/conexao.php");

// Inclui arquivo de protecao que verifica se e o que administrador esta  logado
include_once("../Login/protegeAdm.php");

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Estuda Fácil - Disciplinas Cadastrados</title>
</head>
<?php

?>

<body>
    <div class="containerPai">

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");

        //Instrucao  SQl que busca disciplinas
        $sql = "SELECT Id_Disciplina, Nome
                FROM Disciplina;
        ";

        //Executa a instrucao SQL
        $sqlDisciplinas = mysqli_query($conexao, $sql);
        ?>
        <div class="telaGeral">

            <div class="filtro">
                <a href="../TelaAdm/telaInicialAdm.php" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class="telaPrincipal">
                <div>
                    <h2>Quer adicionar de uma nova disciplina?</h2>
                    <a href='telaCadDisciplina.php'>
                        <button style='background-color: #c9f6f1; color: black ;'>Clique aqui</button>
                    </a>
                </div>

                <br>

                <h1>Lista de Disciplinas </h1>

                <div class='classeMedia420' style="width: 90%;height: 550px; padding: 20px; box-sizing: content-box; overflow-y: auto;
                 overflow-x: hidden;">
                    <?php
                    //Se não retorna nada, aparare alerta
                    if (mysqli_num_rows($sqlDisciplinas) == 0) {
                        echo "<div class='alert alert-info'>Nenhum disciplinas cadastrado.</div>";
                    } else {
                        //Exibe os disciplinas cadastradas
                        while ($sqlDisciplinasAdm = mysqli_fetch_assoc($sqlDisciplinas)) {
                            echo "
                                <hr>
                                <div class='divPergunta-Tutor' style='width: 100%;display:flex; justify-content:space-between !important;'>
                                    <div class='nome-descricao'>
                                        <div class='conteudo'>
                                            <p style='font-size: 50px; display:flex; justify-content: left; word-break: break-word;'> {$sqlDisciplinasAdm['Nome']}</p>
                                            <p style='font-size: 20px; display:flex; justify-content: left; ;'>Id: {$sqlDisciplinasAdm['Id_Disciplina']}</p>
                                        </div>
                                    </div>
                                    
                                    <div class='conteudoLinha' style = 'gap: 12px;'>
                                        <a style='color: white !important; ' href='deletarDisciplina.php?Id_Disciplina={$sqlDisciplinasAdm['Id_Disciplina']}'>
                                            <i class='bi bi-trash-fill'></i>
                                        </a>

                                        <a style='color: white ;' href='editarDisciplina.php?Id_Disciplina={$sqlDisciplinasAdm['Id_Disciplina']}'>
                                            <i class='bi bi-pencil-fill'></i>
                                        </a>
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