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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="../css/styles.css">
    <title>Estuda Fácil - Tela do Adm</title>
</head>

<body>

    <div class="containerPai">
        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");

        $sql = "SELECT * FROM Usuario
                    WHERE perfil = 'ADM'
            ";
        $resultado = mysqli_query($conexao, $sql);
        $adm = mysqli_fetch_assoc($resultado);

        ?>
        <div class="telaGeral">
            <div class="telaPrincipal">
                <div class="infoPerfil">
                    <div class="perfil">
                        <div class="tutor">
                            <i class="bi bi-person-circle"></i>
                            <div class="coluna">
                                <p><?php echo "{$adm['Nome']}"; ?></p>
                            </div>
                        </div>
                        <div class="coluna">
                            <a href='../TelaUsuarios/telaEditarArea.php'>
                                <button>Editar</button>
                            </a>
                            <a href="../Login/alterarSenha.php">
                                <button>
                                    Alterar senha
                                </button>
                            </a>
                            <a href='../Login/logout.php'>
                                <button>Sair</button>
                            </a>
                        </div>
                    </div>

                    <?php
                    //faz a contagem de quantos usuarios possuem no banco de dados
                    $sql1 = "SELECT 
                                    Count(u.Id_Usuario) AS qtdeUsuarios
                                FROM Usuario u
                                WHERE u.perfil = 'USER' 
                        ";

                    //executa o codigo acima
                    $qtdeUsuarios = mysqli_query($conexao, $sql1);
                    $qtdeU = mysqli_fetch_assoc($qtdeUsuarios);

                    //faz a contagem de quantas respostas possuem no banco de dados
                    $sql2 = "SELECT 
                                    Count(r.Id_Resposta) AS qtdeRespostas
                                FROM Resposta r;
                        ";
                    //executa o codigo acima
                    $qtdeRespostas = mysqli_query($conexao, $sql2);
                    $qtdeR = mysqli_fetch_assoc($qtdeRespostas);

                    //faz a contagem de quantas perguntas possuem no banco de dados
                    $sql3 = "SELECT 
                                    Count(p.Id_Pergunta) AS qtdePerguntas
                                FROM Pergunta p;
                        ";
                    //executa o codigo acima
                    $qtdePerguntas = mysqli_query($conexao, $sql3);
                    $qtdeP = mysqli_fetch_assoc($qtdePerguntas);

                    //faz a contagem de quantas disciplinas possuem no banco de dados
                    $sql4 = "SELECT 
                                    Count(d.Id_Disciplina) AS qtdeDisciplinas
                                FROM Disciplina d;
                        ";
                    //executa o codigo acima
                    $qtdeDisciplinas = mysqli_query($conexao, $sql4);
                    $qtdeD = mysqli_fetch_assoc($qtdeDisciplinas);

                    //faz a contagem de quantos materiais didaticos possuem no banco de dados
                    $sql5 = "SELECT 
                                    Count(md.Id_Material) AS qtdeMateriais
                                FROM Material_Didatico md;
                        ";
                    //executa o codigo acima
                    $qtdeMateriais = mysqli_query($conexao, $sql5);
                    $qtdeMd = mysqli_fetch_assoc($qtdeMateriais);


                    ?>

                    <!-- Mostra o card de cada item acima com botao para direcionar o usuario  -->
                    <div class="infoAdm">
                        <div class="cardAdm">
                            <p>Quantidades de Usuários Cadastrados: <?php echo $qtdeU['qtdeUsuarios']; ?></p>
                            <button><a href="../TelaAdm/telaUsuariosCadastrados.php">Visualizar</a></button>

                        </div>

                        <div class="cardAdm">
                            <p>Quantidades de Perguntas Cadastradas: <?php echo $qtdeP['qtdePerguntas']; ?></p>
                            <button><a href="../TelaAdm/telaPerguntasCadastradas.php">Visualizar</a></button>
                        </div>

                        <div class="cardAdm">
                            <p>Quantidades de Respostas Cadastradas: <?php echo $qtdeR['qtdeRespostas']; ?></p>
                            <button><a href="../TelaAdm/telaRepostasCadastradas.php">Visualizar</a></button>
                        </div>

                        <div class="cardAdm">
                            <p>Quantidades de Disciplinas Cadastradas: <?php echo $qtdeD['qtdeDisciplinas']; ?></p>
                            <button><a href="../TelaAdm/telaDisciplinasCadastradas.php">Visualizar</a></button>
                        </div>

                        <div class="cardAdm">
                            <p>Quantidades de Materiais Didáticos Cadastradas: <?php echo $qtdeMd['qtdeMateriais']; ?></p>
                            <button><a href="../TelaAdm/telaMateriaisCadastrados.php">Visualizar</a></button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>