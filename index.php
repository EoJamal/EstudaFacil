<?php
    // Inicia uma nova sessão ou retoma a sessão existente
    session_start();
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estuda Fácil - Login</title>
    <link rel="stylesheet" href="css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

<body>
    <div class="containerPai">
        <div class="containerPrincipal">
            <div class="painel-esquerdo">
                <img src="img/logo/logo_estudaFacil_semFundo.png" alt="Logo EstudaFácil">
                <div style="display: flex; flex-direction:column; align-items: center;">
                    <h2>Bem-vindo <br>ao<br> EstudaFácil</h2>
                    <p>Fazer cadastro</p>
                    <a href="Login/telaCadastro.php">
                        <button>
                            Cadastrar
                        </button>
                    </a>
                    <br>
                    <a href="Login/esqueciSenha.php">
                        <button>
                            Esqueci a senha
                        </button>
                    </a>
                </div>
            </div>



            <div class="painel-direito">
                <h2>Faça seu login</h2>
                <p>Preencha os campos com seus dados</p>

                <form method="POST" action="index.php">

                    <div class="form-group">
                        <span class="input-icone">
                            <i class="bi bi-envelope-fill"></i>
                        </span>
                        <input name="email" type="email" id="email" placeholder="Email" required>
                    </div>

                    <div class="form-group">
                        <span class="input-icone"><i class="bi bi-lock-fill"></i></span>
                        <input name="senha" type="password" id="senha" placeholder="Senha" required>
                    </div>

                    <button type="submit">Entrar</button>
                </form>


                
                <?php
                
                    //Executa somente quando os campos estiverem preenchidos
                    if(isset($_POST['email']) && isset($_POST['senha'])){
                        
                        //Abre o BD
                        include_once("Conexao/conexao.php");
                        //Intrução SQL para procurar o email no BD
                        $sql = "select * from Usuario
                        where Email = '{$_POST['email']}'
                        ";
                        //Executa a instrução acima
                        $resultado = mysqli_query($conexao, $sql);
                        
                        //Verifica se encontrou resultado
                        if(mysqli_num_rows($resultado) == 0){
                            $erro = "Usuário não encontrado.";
                        }else{
                            //Lê os dados do usuário encontrado
                            $u = mysqli_fetch_assoc($resultado);
                            if(!password_verify($_POST['senha'], $u['Senha'])){
                                $erro = "Senha incorreta";
                            }
                        }

                        //Veririca se encontrou algum erro
                        if(empty($erro)){
                            //Acesso permitido
                            
                            $_SESSION['id'] = (int)$u['Id_Usuario'];
                            $_SESSION['email'] = $u['Email'];
                            $_SESSION['perfil'] = $u['perfil'];//Determina que area ele por acessar
                            if($u['perfil'] == 'USER'){
                                header("location:TelaUsuarios/telaForum.php"); 
                            }else{
                                header("location:TelaAdm/telaInicialAdm.php");
                            }
                        }else{
                            //Acesso negado
                            echo "
                                <br>
                                <div class='text-center'>
                                    $erro
                                </div>
                            ";
                        }   
                    }

                ?>

            </div>
        </div>
    </div>
</body>
</html>