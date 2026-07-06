    <?php
    // Inclui arquivo de protecao que verifica se usuario esta logado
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
        <title>Estuda Fácil - Tela de Perfil</title>
    </head>

    <body>
        <div class="containerPai">

            <?php
            // Inclui a barra de navegação
            include_once("../NavBar/navBar.php");
            ?>

            <div class="telaGeral">
                <div class="telaPrincipal">
                    <?php
                    // Conexão com o banco de dados
                    include_once("../Conexao/conexao.php");

                    // ID do usuário logado (da sessao)
                    $id = $_SESSION['id'];

                    // Verifica se foi passado um Id_Usuario via GET (visualizar outro perfil)
                    if (isset($_GET['Id_Usuario'])) {
                        $idUsuario = $_GET['Id_Usuario'];
                    } else {
                        $idUsuario = null;
                    }

                    // Se nenhum ID foi passado, usa o ID da sessao (perfil proprio).
                    // Caso contrario, busca o perfil do ID passado por GET.
                    if ($idUsuario == null || $idUsuario == "") {
                        $sql = "SELECT * FROM Usuario WHERE Id_Usuario = {$_SESSION['id']}";
                    } else {
                        $sql = "SELECT * FROM Usuario WHERE Id_Usuario = $idUsuario";
                    }


                    // Executa a consulta e obtém os dados do usuario
                    $resultado = mysqli_query($conexao, $sql);
                    $usuario = mysqli_fetch_assoc($resultado);

                    // Armazena campos em variáveis para uso
                    $apelido = $usuario['Apelido'];
                    $bio = $usuario['Bio'];
                    $email = $usuario['Email'];
                    $telefone = $usuario['Telefone'];
                    ?>

                    <div class="infoPerfil">
                        <div class="perfil">
                            <div class="tutor">
                                <?php
                                // Se houver foto, exibe a imagem do usuário; caso contrário, exibe ícone padrão
                                if ($usuario['foto'] != null && $usuario['foto'] != "") {
                                    echo "<img src='../img_u/{$usuario['foto']}' alt='Foto de perfil' width='250px' height='250px' style='border-radius: 50%; object-fit: cover;'>";
                                } else {
                                    // Ícone do Bootstrap para usuário sem foto cadastrda
                                    echo "<i class='bi bi-person-circle
                                        '></i>";
                                }
                                ?>

                                <div class="coluna">
                                    <p><?php echo $usuario['Nome'] ?></p>
                                    <span><?php echo "Apelido: $apelido";    ?></span>
                                </div>
                            </div>
                            <?php

                            // Se o perfil sendo visto for do usuário logado,
                            // exibe botão de editar, alterar senha e sair (link para telaEditarArea.php)
                            if ($_SESSION['id'] == $idUsuario || $idUsuario == null) {
                                echo "
                                    <div class='coluna'>
                                        <a href='../TelaUsuarios/telaEditarArea.php'>
                                            <button>
                                                Editar Área
                                            </button>
                                        </a>
                                        <a href='../Login/alterarSenha.php'>
                                            <button>
                                                Alterar senha
                                            </button>
                                        </a>
                                        <a href='../Login/logout.php'>
                                            <button>
                                                Sair
                                            </button>
                                        </a>
                                    </div>
                                ";
                            }
                            ?>
                        </div>
                        <br>

                        <div class="dadosPessoais">
                            <h2>Dados pessoais:</h2>
                            <p><?php echo "Bio: $bio" ?></p>
                            <p><?php echo "Telefone: $telefone" ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
    </html>