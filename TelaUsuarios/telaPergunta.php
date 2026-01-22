<?php
    // Inclui arquivo de protecao que verifica se usuario esta logado
    include_once("../Login/protegeTela.php");

    // Define a pergunta atual na sessao a partir de POST ou GET, ou 0 se nao informado
    if (isset($_POST['Id_Pergunta']))
        $_SESSION['pergunta'] = $_POST['Id_Pergunta'];
    else if (isset($_GET['Id_Pergunta'])) {
        $_SESSION['pergunta'] = $_GET['Id_Pergunta'];
    } else
        $_SESSION['pergunta'] = 0;
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Estuda Fácil - Tela de Pergunta</title>
</head>

<body>
    <div class="containerPai">

        <?php
        // Conexão com o banco de dados
        include_once("../Conexao/conexao.php");

        // Inclui a barra de navegacao
        include_once("../NavBar/navBar.php");

        // Se veio Id_Pergunta por GET, carrega dados da pergunta e do autor
        if (isset($_GET['Id_Pergunta'])) {
            $i = $_GET['Id_Pergunta'];

            $sql = "SELECT p.assunto, u.nome, d.nome as disciplina, u.foto
                        FROM Pergunta p
                        INNER JOIN Disciplina d ON d.Id_Disciplina = p.Id_Disciplina
                        INNER JOIN Usuario u ON u.Id_Usuario = p.Id_Usuario
                        WHERE p.Id_Pergunta = '$i';";

            $resultadoPerg = mysqli_query($conexao, $sql);

            $Perg = mysqli_fetch_assoc($resultadoPerg);
        } else if (isset($_POST['Id_Pergunta'])) {
            // Se veio Id_Pergunta por POST, faz o mesmo
            $i = $_POST['Id_Pergunta'];

            $sql = "SELECT p.assunto, u.nome, d.nome as disciplina, u.foto
                        FROM Pergunta p
                        INNER JOIN Disciplina d ON d.Id_Disciplina = p.Id_Disciplina
                        INNER JOIN Usuario u ON u.Id_Usuario = p.Id_Usuario
                        WHERE p.Id_Pergunta = '$i';";

            $resultadoPerg = mysqli_query($conexao, $sql);

            $Perg = mysqli_fetch_assoc($resultadoPerg);
        } else {
            // Se nenhum id de pergunta, inicializa variaveis vazias para evitar avisos
            $Perg = array(
                'assunto'   => '',
                'nome'  => '',
                'disciplina' => '',
                'foto' => ''
            );
        }
        ?>

        <div class="telaGeral">
            <div class="filtro">
                <a href="../TelaUsuarios/telaForum.php" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class="telaPrincipal">
                <div class="containerPerguntaFeita">
                    <p>
                        <?php echo $Perg['assunto']; ?>
                    </p>
                    <div class="infoPergunta">
                        <?php
                            // Exibe foto do autor se existir, senao mostra icone padrao
                            if ($Perg['foto'] != null && $Perg['foto'] != "") {
                                echo "<img src='../img_u/{$Perg['foto']}' alt='Foto de perfil' width='50px' height='50px' style='border-radius: 50%; object-fit: cover;'>";
                            } else {
                                echo "<i class='bi bi-person-circle
                                    '></i>";
                            }
                        ?>
                        <span>
                            <?php echo $Perg['nome']; ?>
                        </span>
                        <br />
                        <span style="margin-left: 40px;">Matéria:
                            <?php echo $Perg['disciplina']; ?>
                        </span>
                    </div>

                    <div class="resposta-form">
                        <form method="POST" action="telaPergunta.php">
                            <input name="resposta" type="text" placeholder="Escreva sua resposta" required>
                            <input type="hidden" name="Id_Pergunta" value="<?php echo isset($_GET['Id_Pergunta']) ? $_GET['Id_Pergunta'] : "0"; ?>">
                            <button type="submit">Responder</button>
                        </form>

                        <?php

                        // Tratamento do envio de resposta
                        if (isset($_POST['resposta'])) {
                            include_once("../Conexao/conexao.php");

                            if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                                //Lendo os campos do formulário
                                $resposta = $_POST['resposta'];

                                // Insere a resposta na tabela, associando ao usuario logado e a pergunta atual
                                $sql1 = "insert into Resposta Values
                                    (null, '$resposta', '$i', '{$_SESSION['id']}');
                                ";
                                    
                                if (mysqli_query($conexao, $sql1)) {
                                    // Em caso de sucesso, alerta e recarrega a pagina da pergunta
                                    echo "<script>alert('Pergunta Cadastrada com Sucesso!');</script>";
                                    header("location: telaPergunta.php?Id_Pergunta=" . $i);
                                    exit();
                                } else {
                                    // Em caso de erro, alerta e recarrega a pagina
                                    echo "Erro ao Cadastrar Pergunta!";
                                    header("location: telaPergunta.php?Id_Pergunta=" . $i);
                                }
                            }
                        }


                        ?>

                    </div>
                </div>
                <h2>Respostas</h2>

                <div style="height: 500px; overflow-y: auto;">

                    <?php

                    // Garante que $i esteja definido se veio por GET
                    if (isset($_GET['Id_Pergunta'])) {
                        $i = $_GET['Id_Pergunta'];
                    }

                    // Busca respostas relacionadas a pergunta e dados dos autores
                    $sql1 = "SELECT r.resposta, u.nome, u.Id_Usuario, u.foto    
                                    FROM Resposta r
                                    INNER JOIN Usuario u ON u.Id_Usuario = r.Id_Usuario
                                    INNER JOIN Pergunta p ON p.Id_Pergunta = r.Id_Pergunta
                                    WHERE p.Id_Pergunta = '$i' 
                                    AND u.Id_Usuario = r.Id_Usuario;";

                    $resultadoResp = mysqli_query($conexao, $sql1);

                    // Se nao houver respostas, exibe mensagem informativa
                    if (mysqli_num_rows($resultadoResp) == 0) {
                        echo "<div class='alert alert-info'>Nenhuma resposta cadastrada.</div>";
                    } else {
                        // Percorre as respostas e exibe cada uma
                        while ($Resp = mysqli_fetch_assoc($resultadoResp)) {
                            if ($Resp['foto'] != null && $Resp['foto'] != "") {
                                // Exibe resposta com imagem do usuario quando houver foto
                                echo "
                                    <hr>
                                    <div class='resposta'>
                                        <div class='infoPergunta'>
                                            <a href='../TelaUsuarios/telaMinhaArea.php?Id_Usuario={$Resp['Id_Usuario']}'>
                                                <img src='../img_u/{$Resp['foto']}' alt='Foto de perfil' width=60px; height=60px; style='border-radius: 50%; object-fit: cover;'>
                                                    {$Resp['nome']}
                                                </img>
                                            </a>
                                        </div>
                                        <br>
                                        <div class='resposta-texto'>
                                            <p style= width: 400px;>Resposta: {$Resp['resposta']}</p>
                                        </div>
                                        
                                    </div>
                                ";
                            } else {
                                // Exibe resposta sem imagem usando o icone padrao
                                echo "
                                    <hr>
                                    <div class='resposta'>
                                        <div class='infoPergunta'>
                                            <a href='../TelaUsuarios/telaMinhaArea.php?Id_Usuario={$Resp['Id_Usuario']}' <i class='bi bi-person-circle'></i> {$Resp['nome']}</a>
                                        </div>
                                        <br>
                                        <div class='resposta-texto'>
                                            <p style= width: 400px;>Resposta: {$Resp['resposta']}</p>
                                        </div>
                                        
                                    </div>
                                ";
                            }
                        }
                    }

                    ?>
                </div>
            </div>
        </div>
    </div>
</body>

</html>