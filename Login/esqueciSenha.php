<!DOCTYPE html>
<html lang='pt-br'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.0'>
    <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css' rel='stylesheet' integrity='sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr' crossorigin='anonymous'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css'>
    <link rel='stylesheet' href='../css/styles.css'>
    <title>Estuda Fácil - Redefinir Senha</title>
</head>

<body>
    <div class='containerPai'>
        <div class='telaGeral' style="margin-left: 0 !important; padding-left: 0 !important">

            <div class="filtro">
                <a href="../index.php" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class='editarPerfil ' style="display: flex; flex-wrap: wrap; gap: 20px; align-content: center; align-items : center; ">
                <h1>Redefinir senha</h1>

                <form method="POST" action="esqueciSenha.php">

                    <?php

                    if (isset($_POST['email']) && isset($_POST['telefone']) && isset($_POST['novaSenha']) && isset($_POST['novaSenhaConfirma'])) {

                        $email = $_POST['email'];
                        $telefone = $_POST['telefone'];
                        $senhaTeste = $_POST['novaSenha'];
                        $senhaTeste2 = $_POST['novaSenhaConfirma'];
                        $novaSenha = password_hash($_POST['novaSenha'], PASSWORD_DEFAULT);

                        include_once("../Conexao/conexao.php");

                        //Instrução SQL para procurar o usuário na tabela
                        if($telefone != ''){
                            $sql = "SELECT * FROM Usuario
                                WHERE Email = '$email' AND Telefone = '$telefone';
                            ";
                        }else{
                            $sql = "SELECT * FROM Usuario
                                WHERE Email = '$email' AND Telefone IS NULL;
                            ";
                        }
                        

                        //Executa a intrução SQL acima
                        $resultado = mysqli_query($conexao, $sql);

                        //Verifica se o email de usuario ja está cadastrado
                        if (mysqli_num_rows($resultado) <= 0) {
                            //Usuario não encontrado
                            echo "
                                <br>
                                <div class='text-center'>
                                    <div class='alert alert-info'>
                                        Usuário não existe!
                                    </div>
                                </div>
                            ";

                            //Verifica se a senha está correta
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

                            //Associa a instrucao resultado numa variavel
                            $info = mysqli_fetch_assoc($resultado);
                            //Instrução SQL para cadastrar o usuário
                            $sql1 = "UPDATE Usuario
                                SET Senha = '$novaSenha'
                                WHERE Id_Usuario = {$info['Id_Usuario']}
                            ";

                            //Executa a intrução SQL acima
                            if (mysqli_query($conexao, $sql1)) {
                                //Direciona de volta para tela de login
                                header("location:../index.php");
                            }
                        }
                    }


                    ?>

                    <label class='form-label'>*Digite seu email e telefone para identificação</label>

                    <div class='form-group'>
                        <label for='email' class='form-label'>Email</label>
                        <input type='text' class='form-control' id='email' name='email' placeholder='Seu Email' required>

                        <br>
                        <label for='telefone' class='form-label'>Telefone:</label>
                        <input type='text' class='form-control' id='telefone' name='telefone' placeholder='Seu Telefone'>

                        <br>
                        <label for='novaSenha' class='form-label'>Nova Senha:</label>
                        <input type='password' class='form-control' id='novaSenha' name='novaSenha' placeholder='Sua Nova Senha' required>

                        <br>
                        <label for='novaSenhaConfirma' class='form-label'>Confirma Nova Senha:</label>
                        <input type='password' class='form-control' id='novaSenhaConfirma' name='novaSenhaConfirma' placeholder='Confirmação da Sua Nova Senha' required>
                    </div>
                    <button type='submit'>Salvar Alterações</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>