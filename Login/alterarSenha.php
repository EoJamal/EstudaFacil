<?php
// Inclui arquivo de proteção que verifica se usuário está logado
include_once("../Login/protegeTela.php");
?>

<!DOCTYPE html>
<html lang='pt-br'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr' crossorigin='anonymous'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
    <link rel='stylesheet' href='../css/styles.css'>
    <title>Estuda Fácil - Alterar Senha</title>
</head>

<body>
    <div class='containerPai'>

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");

        //recebe informações da sessão
        $idUsuario = $_SESSION['id'];
        $perfilUsuario = $_SESSION['perfil'];
        ?>

        <div class='telaGeral'>

            <div class="filtro">
                <?php

                    if($_SESSION['perfil'] == "ADM"){
                        echo "
                            <a href='../TelaAdm/telaInicialAdm.php' class='voltar'>
                                <i class='bi bi-arrow-return-left'></i>
                            </a>  
                        ";
                    }else{
                        echo "
                            <a href='../TelaUsuarios/telaMinhaArea.php' class='voltar'>
                                <i class='bi bi-arrow-return-left'></i>
                            </a>
                        ";
                    }
                ?>
            </div>

            <?php

            //Verifica se os campos já estão preenchidos
            if (isset($_POST['senhaAtual']) && isset($_POST['novaSenha']) && isset($_POST['novaSenhaConfirma'])) {

                //recebe as informações dos campos
                $senhaAtual = $_POST['senhaAtual'];
                $senhaTeste = $_POST['novaSenha'];
                $senhaTeste2 = $_POST['novaSenhaConfirma'];
                $novaSenha = password_hash($_POST['novaSenha'], PASSWORD_DEFAULT);

                // Inclui arquivo de conexão com banco de dados
                include_once("../Conexao/conexao.php");

                //Instrução SQL para procurar a senha na tabela de Usuario
                $sql = "SELECT Senha FROM Usuario
                        WHERE Id_Usuario = '$idUsuario';
                ";

                //Executa a intrução SQL acima
                $resultado = mysqli_query($conexao, $sql);
                $usuario = mysqli_fetch_assoc($resultado);

                $senhaBanco = $usuario['Senha'];

                //Verifica se a senha do usuario está certa
                if (!password_verify($senhaAtual, $senhaBanco)) {

                    //Senha atual errada
                    echo "
                        <br>
                        <div class='text-center'>
                            <div class='alert alert-info'>
                                Senha atual incorreta!
                            </div>
                        </div>
                    ";
                } else if ($senhaTeste != $senhaTeste2) {

                    //Senha errada
                    echo "
                        <br>
                        <div class='text-center'>
                            <div class='alert alert-info'>
                                As senhas não coincidem! Digite novamente.
                            </div>
                        </div>
                    ";
                } else {
                    //Instrução SQL para atualizar a senha
                    $sql1 = "UPDATE Usuario
                        SET Senha = '$novaSenha'
                        WHERE Id_Usuario = '$idUsuario' 
                    ";

                    //Executa a intrução SQL acima
                    mysqli_query($conexao, $sql1);
                    
                    //Direciona de volta para tela de login
                    header("location:../Login/logout.php");
                }
            }
            ?>

            <div class='editarPerfil' style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; ">
                <h1>Altere sua senha</h1>

                <form name="alterarSenha" method="POST" action="alterarSenha.php">

                <?php
                ?>

                    <div class='form-group'>
                        <label for='senhaAtual' class='form-label'>Senha Atual:</label>
                        <input type='password' class='form-control' id='senhaAtual' name='senhaAtual' placeholder='Sua Senha Atual' required>

                        <br>
                        <label for='novaSenha' class='form-label'>Nova Senha:</label>
                        <input type='password' class='form-control' id='novaSenha' name='novaSenha' placeholder='Sua Nova Senha' required>

                        <br>
                        <label for='novaSenhaConfirma' class='form-label'>Confirmar Nova Senha:</label>
                        <input type='password' class='form-control' id='novaSenhaConfirma' name='novaSenhaConfirma' placeholder='Confirmação da Sua Nova Senha' required>
                    </div>
                    <button type='submit'>Salvar Alterações</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>