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
    <title>Estuda Fácil - Respostas Cadastradas</title>
</head>
<?php

?>

<body>
    <div class="containerPai">

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");

        //Instrucao  SQl que busca respostas
        $sql = "SELECT r.Id_Resposta, r.Resposta, u.Nome, p.Assunto
                FROM Resposta r
                INNER JOIN Usuario u ON u.Id_Usuario = r.Id_Usuario
                INNER JOIN Pergunta p ON p.Id_Pergunta = r.Id_Pergunta;
        ";

        //Executa a instrucao SQL
        $sqlResposta = mysqli_query($conexao, $sql);


        ?>
        <div class="telaGeral">

            <div class="filtro">
                <a href="../TelaAdm/telaInicialAdm.php" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class="telaPrincipal">
                <h1>Lista de Resposta </h1>

                <div class='classeMedia420' style="width: 100%;height: 550px; padding: 20px; box-sizing: content-box; overflow-y: auto; overflow-x: hidden;">
                    <?php
                    //Se não retorna nada, aparare alerta
                    if (mysqli_num_rows($sqlResposta) == 0) {
                        echo "<div class='alert alert-info'>Nenhum resposta cadastrado.</div>";
                    } else {
                        //Exibe os usuários cadastrados
                        while ($sqlRespostaAdm = mysqli_fetch_assoc($sqlResposta)) {
                            echo "
                                <hr>
                                <div class='divPergunta-Tutor'>
                                    <div class='nome-descricao'>
                                        <div class='conteudo'>
                                            <p style='font-size: 20px; display:flex; justify-content: left; word-break: break-word;'>Resposta: {$sqlRespostaAdm['Resposta']}</p>
                                        </div>
                                    </div>
                                        <div class='conteudo' style = 'gap: 12px;'>
                                            <span style=' word-break: break-word;'>Assunto pergunta: {$sqlRespostaAdm['Assunto']}</span>
                                            <span>Feita por: {$sqlRespostaAdm['Nome']}</span>
                                        </div>
                                    
                                        <div class='conteudo' style = 'gap: 12px;'>
                                            <a style='color: white !important; ' href='deletarResposta.php?Id_Resposta={$sqlRespostaAdm['Id_Resposta']}'>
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