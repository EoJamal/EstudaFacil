<?php
// Inicia uma nova sessão ou retoma a sessão existente
session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estuda Fácil - Cadastro</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="containerPai">
        <div class="containerPrincipal">
            <div class="painel-esquerdo">
                <img src="../img/logo/logo_estudaFacil_semFundo.png" alt="Logo EstudaFácil">
                <div style="display: flex; flex-direction:column; align-items: center;">
                    <h2>Bem-vindo <br>ao<br> Estuda Fácil</h2>
                    <p>Acesse sua Conta</p>
                    <a href="../index.php"><button>Entrar</button></a>
                </div>
            </div>



            <div class="painel-direito">
                <h2>Crie sua Conta</h2>
                <p>Preencha os campos com seus dados</p>
                <form method="POST" action="telaCadastro.php">
                    <div class="form-group">
                        <span class="input-icone">
                            <i class="bi bi-person-fill"></i>
                        </span>
                        <input name="nome" id="nome" type="text" placeholder="Nome" required>
                    </div>

                    <div class="form-group">
                        <span class="input-icone"><i class="bi bi-envelope-fill"></i></span>
                        <input name="email" id="email" type="email" placeholder="Email" required>
                    </div>

                    <div class="form-group">
                        <span class="input-icone"><i class="bi bi-lock-fill"></i></span>
                        <input name="senha" id="senha" type="password" placeholder="Senha" required>
                    </div>
                    <div class="form-group">
                        <span class="input-icone"><i class="bi bi-lock-fill"></i></span>
                        <input name="senha2" id="senha2" type="password" placeholder="Confirme sua Senha" required>
                    </div>
                    <button type="submit">Cadastrar</button>
                </form>

                <?php
                if (isset($_POST['nome']) && isset($_POST['email']) && isset($_POST['senha']) && isset($_POST['senha2'])) {

                    $nome = $_POST['nome'];
                    $email = $_POST['email'];
                    $senhaTeste = $_POST['senha'];
                    $senhaTeste2 = $_POST['senha2'];
                    $senha = password_hash($_POST['senha'], PASSWORD_DEFAULT);

                    include_once("../Conexao/conexao.php");

                    //Instrução SQL para procurar o usuário na tabela
                    $sql = "SELECT * FROM Usuario where Email = '$email'";

                    //Executa a intrução SQL acima
                    $resultado = mysqli_query($conexao, $sql);

                    //Verifica se o nome de usuario ja está cadastrado
                    if (mysqli_num_rows($resultado) > 0) {

                        //Usuario não encontrado
                        echo "
                                <br>
                                <div class='text-center'>
                                    Usuário já cadastrado!
                                </div>
                            ";
                    } else if ($senhaTeste != $senhaTeste2) {

                        //Senha errada
                        echo "
                                <br>
                                <div class='text-center'>
                                    As senhas não coincidem! Digite novamente.
                                </div>
                            ";
                    } else {
                        //Instrução SQL para cadastrar o usuário
                        $sql1 = "INSERT INTO Usuario VALUES
                            (null, '$nome', null, '$email', null, '$senha', null, 'USER', null);";

                        //Executa a intrução SQL acima
                        mysqli_query($conexao, $sql1);

                        $sqlSession = "SELECT * FROM Usuario WHERE Email = '$email'";

                        //Executa a intrução SQL acima
                        $resultadoSession = mysqli_query($conexao, $sqlSession);

                        //Guarda informacoes atraves da sessao
                        $u = mysqli_fetch_assoc($resultadoSession);
                        $_SESSION["id"] = (int)$u['Id_Usuario'];
                        $_SESSION['email'] = $u['Email'];
                        $_SESSION['perfil'] = $u['perfil'];
                        //Exibe a mensagem de confirmação
                        if ($u['perfil'] == 'USER') {
                            header("location:../TelaUsuarios/telaForum.php");
                        }
                    }
                }
                ?>
            </div>
        </div>
    </div>
</body>

</html>