<?php
// Inclui arquivo de protecao que verifica se usuario esta logado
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
    <title>Estuda Fácil - Tela de Editar Perfil</title>
</head>

<?php
// Conexão com o banco de dados
include_once('../Conexao/conexao.php');
?>

<body>
    <div class='containerPai'>

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");
        ?>

        <div class='telaGeral'>
            <div class="filtro">
                <?php
                if ($_SESSION['perfil'] == "USER")
                    echo "
                            <a href='../TelaUsuarios/telaMinhaArea.php' class='voltar'>
                                <i class='bi bi-arrow-return-left'></i>
                            </a>
                        ";
                else
                    echo "
                        <a href='../TelaAdm/telaInicialAdm.php' class='voltar'>
                            <i class='bi bi-arrow-return-left'></i>
                        </a>
                    ";
                ?>
            </div>

            <div class="telaPrincipal">
                <div class='editarPerfil ' style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; ">
                    <h1>Editar Perfil</h1>
                    <?php

                    // Pega id do usuario logado na sessao
                    $idUsuario = $_SESSION['id'];

                    // Busca dados atuais do usuario no banco
                    $sql = "SELECT * FROM Usuario WHERE Id_Usuario = $idUsuario";
                    $resultado = mysqli_query($conexao, $sql);
                    $usuario = mysqli_fetch_assoc($resultado);

                    // Se o formulario foi enviado, processa a atualizacao
                    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
                        // Recebe campos do formulario
                        $nome = $_POST['nome'];
                        $apelido = $_POST['apelido'];
                        $email = $_POST['email'];
                        $telefone = $_POST['telefone'];
                        $bio = $_POST['bio'];

                        // Verifica se foi enviado um arquivo de foto
                        if (!empty($_FILES['foto']['name'])) {
                            //Pegando o nome temporário da foto
                            $tmp_foto = $_FILES['foto']['tmp_name'];
                            //Pegando o nome da foto
                            $nome_foto = $_FILES['foto']['name'];
                            //Pegando a extensão da foto
                            $ext = strrchr($nome_foto, ".");
                            //Gera um nome aleatório para a imagem
                            $novonome = md5(microtime()) . $ext;
                            //Especifica a pasta onde será salva a imagem
                            $destino = "../img_u/" . $novonome;
                            //Salva a imagem na pasta

                            if (move_uploaded_file($tmp_foto, $destino)) {
                                //define o nome da foto para ser inserido na tabela
                                $foto = $novonome;
                                // Inclui foto no UPDATE somente se nova imagem foi enviada 
                                $sqlUpdate = "UPDATE Usuario 
                                                SET Nome = '$nome', 
                                                    Apelido = '$apelido', 
                                                    Email = '$email', 
                                                    Telefone = '$telefone', 
                                                    Bio = '$bio',
                                                    foto = '$foto'  
                                                WHERE Id_Usuario = $idUsuario";
                            } else {
                                echo "<div class='alert alert-danger'>Erro ao fazer upload da imagem</div>";
                                return;
                            }
                        } else {
                            // Sem nova imagem, atualiza outros campos apenas
                            $sqlUpdate = "UPDATE Usuario 
                                            SET Nome = '$nome', 
                                                Apelido = '$apelido', 
                                                Email = '$email', 
                                                Telefone = '$telefone', 
                                                Bio = '$bio'
                                            WHERE Id_Usuario = $idUsuario";
                        }

                        // Executa o update no banco
                        if (mysqli_query($conexao, $sqlUpdate)) {

                            if ($_SESSION['perfil'] == "USER")
                                header("location: ../TelaUsuarios/telaMinhaArea.php");
                            else
                                header("location: ../TelaAdm/telaInicialAdm.php");
                        } else {
                            echo "<div class='alert alert-danger'>Erro ao atualizar: " . mysqli_error($conexao) . "</div>";
                        }
                    }

                    ?>

                    <form method="POST" action="telaEditarArea.php" enctype="multipart/form-data">

                        <div class='form-group'>
                            <label for='nome' class='form-label'>Nome:</label>
                            <input type='text' class='form-control' id='nome' name='nome' placeholder='Seu nome' value="<?php echo $usuario['Nome'] ?>" required>
                        </div>

                        <div class='form-group'>
                            <label for='nome' class='form-label'>Apelido:</label>
                            <input type='text' class='form-control' id='apelido' name='apelido' placeholder='Seu apelido' value="<?php echo $usuario['Apelido'] ?>">
                        </div>

                        <div class='form-group'>
                            <label for='email' class='form-label'>E-mail:</label>
                            <input type='email' class='form-control' id='email' name='email' placeholder='Seu e-mail' value="<?php echo $usuario['Email'] ?>" required>
                        </div>

                        <div class='form-group'>
                            <label for='email' class='form-label'>Telefone:</label>
                            <input type='text' class='form-control' id='telefone' name='telefone' placeholder='Seu telefone' value="<?php echo $usuario['Telefone'] ?>">
                        </div>

                        <div class='form-group'>
                            <label for='email' class='form-label'>Bio:</label>
                            <input type='text' class='form-control' id='bio' name='bio' placeholder='Sua bio' value="<?php echo $usuario['Bio'] ?>">
                        </div>

                        <div class="form-group">
                            <label for="foto">Foto</label>
                            <input id="foto" name="foto" type="file" class="form-control" value="<?php echo $usuario['foto']; ?>" accept="image/*">
                        </div>
                        <button type='submit'>Salvar Alterações</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</body>

</html>