<?php
// Inclui arquivo de proteção que verifica se usuário está logado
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
    <title>Estuda Fácil - Tela Incial</title>
</head>

<body>
    <div class="containerPai">
        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");
        ?>
        
        <div class="telaGeral">
            <div class="telaPrincipal">
                <div class="fazerPergunta">
                    <h1>Faça sua pergunta:</h1>
                    <form method="POST" action="../TelaUsuarios/telaCadPergunta.php">
                        <textarea name="assunto" id="assunto" placeholder="Digite sua pergunta aqui..." required></textarea>
                        <div class="linha">
                            <p style="align-self: center; margin: 0 !important">Escolha a Disciplina:</p>
                            <select name="disciplina" class="select-materia" required>
                                <?php
                                // Consulta SQL para buscar disciplinas disponíveis
                                include_once("../Conexao/conexao.php");

                                //Lista de materia cadastrados
                                $sql1 = "SELECT * FROM Disciplina;";
                                $resultado1 = mysqli_query($conexao, $sql1);

                                while ($disciplinaOp = mysqli_fetch_assoc($resultado1)) {
                                    echo "<option value = '{$disciplinaOp['Id_Disciplina']}'>{$disciplinaOp['Nome']}</option>;";
                                }
                                ?>

                            </select>
                            <button id="btnEnviaPergunta" type="submit">Enviar Pergunta</button>
                        </div>
                    </form>

                    <?php
                    // Processamento do formulário de pergunta
                    // Verifica se foram enviados assunto e disciplina
                    if (isset($_POST['assunto']) && isset($_POST['disciplina'])) {
                        include_once("../Conexao/conexao.php");

                        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                            //Lendo os campos do formulário
                            $assunto = $_POST['assunto'];
                            $disciplina = $_POST['disciplina'];

                            $sql = "INSERT INTO Pergunta VALUES
                                    (null, '$assunto', $disciplina, '{$_SESSION['id']}');";

                            // Insere nova pergunta no banco de dados
                            if (!mysqli_query($conexao, $sql)) {

                                echo "Erro ao Cadastrar Pergunta!";
                            }
                        }
                    }
                    ?>

                </div>
                <div class="perguntasDisponiveis">
                    <h1>Perguntas Disponíveis:</h1>
                    <div class="todasPerguntas">

                        <div style="height: 550px; padding: 5px; box-sizing: content-box; overflow-y: auto;">
                            <?php
                            // Consulta SQL para buscar perguntas com contagem de respostas
                            // Join com tabela de disciplinas
                            $sql2 = "SELECT 
                                                p.Id_Pergunta,
                                                p.Assunto,
                                                d.Nome,
                                                COUNT(r.Id_Resposta) AS QtdeRespostas
                                            FROM Pergunta p
                                            INNER JOIN Disciplina d ON p.Id_Disciplina = d.Id_Disciplina
                                            LEFT JOIN Resposta r ON p.Id_Pergunta = r.Id_Pergunta
                                            GROUP BY 
                                                p.Id_Pergunta,
                                                p.Assunto,
                                                d.Nome;";
                            $resultado2 = mysqli_query($conexao, $sql2);
                            if (mysqli_num_rows($resultado2) == 0) {
                                echo "<div class='alert alert-info'>Nenhuma pergunta disponível.</div>";
                            } else {

                                // Exibe cada pergunta com seus detalhes
                                while ($InnerPerguntaDisciplina = mysqli_fetch_assoc($resultado2)) {
                                    echo "
                                        <hr>
                                        <div class='divPergunta-Tutor'>
                                            <div class='conteudo'>
                                                <div class='nome-descricao'>
                                                    <p style=' word-break: break-word;'>{$InnerPerguntaDisciplina['Assunto']}</p>
                                                </div>
                                                <div class='infoConteudo'>
                                                    <div class='info'>
                                                        <span>Quantidade de respostas: {$InnerPerguntaDisciplina['QtdeRespostas']}</span>
                                                    </div>
                                                    <div>
                                                        <span>Matéria: {$InnerPerguntaDisciplina['Nome']}</span>
                                                    </div>
                                                </div>
                                            </div>
                                            <a href='../TelaUsuarios/telaPergunta.php?Id_Pergunta={$InnerPerguntaDisciplina['Id_Pergunta']}'><button class='visualizar-btn'>Visualizar</button></a>
                                        </div>
                                    ";
                                }
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>