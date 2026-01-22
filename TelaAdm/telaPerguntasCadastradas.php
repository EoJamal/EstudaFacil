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
    <title>Estuda Fácil - Perguntas Cadastradas</title>
</head>
<?php

?>

<body>
    <div class="containerPai">

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");

        //Instrucao  SQl que busca perguntas
        $sql = "SELECT p.Id_Pergunta, d.Nome AS NomeDisciplina, u.Nome, p.Assunto
                FROM Pergunta p
                INNER JOIN Usuario u ON u.Id_Usuario = p.Id_Usuario
                INNER JOIN Disciplina d ON p.Id_Disciplina= d.Id_Disciplina;
        ";

        //Executa a instrucao SQL   
        $sqlPergunta = mysqli_query($conexao, $sql);


        ?>
        <div class="telaGeral">

            <div class="filtro">
                <a href="../TelaAdm/telaInicialAdm.php" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class="telaPrincipal">
                <h1>Lista de Pergunta </h1>

                <div class='classeMedia420' style="height: 550px; padding: 20px; box-sizing: content-box; overflow-y: auto;">
                    <?php
                    //Se não retorna nada, aparare alerta
                    if (mysqli_num_rows($sqlPergunta) == 0) {
                        echo "<div class='alert alert-info'>Nenhum pergunta cadastrado.</div>";
                    } else {
                        //Exibe os usuários cadastrados
                        while ($sqlPerguntaAdm = mysqli_fetch_assoc($sqlPergunta)) {
                            echo "
                                <hr>
                                <div class='divPergunta-Tutor'>
                                    <div class='nome-descricao'>
                                        <div class='conteudo'>
                                            <p style='font-size: 20px; display:flex; justify-content: left; word-break: break-word;width: 400px !important'>Pergunta: {$sqlPerguntaAdm['Assunto']}</p>
                                        </div>
                                    </div>
                                        <div class='conteudo' style = 'gap: 12px; '>
                                            <span>Disciplina: {$sqlPerguntaAdm['NomeDisciplina']}</span>
                                            <span>Feita por: {$sqlPerguntaAdm['Nome']}</span>
                                        </div>
                                    
                                        <div class='conteudo' style = 'gap: 12px;'>
                                            <a style='color: white !important; ' href='deletarPergunta.php?Id_Pergunta={$sqlPerguntaAdm['Id_Pergunta']}'>
                                                <i class='bi bi-trash-fill'></i>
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