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
    <title>Estuda Fácil - Usuários Cadastrados</title>
</head>
<?php

?>

<body>
    <div class="containerPai">

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");

        //Instrucao  SQl que busca usuarios
        $sql = "SELECT *
                FROM Usuario
                WHERE perfil = 'USER';
        ";

        //Executa a instrucao SQL
        $sqlUsuario = mysqli_query($conexao, $sql);


        ?>
        <div class="telaGeral">

            <div class="filtro">
                <a href="../TelaAdm/telaInicialAdm.php" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>

            <div class="telaPrincipal">
                <h1>Lista de Usuários </h1>

                <div class='classeMedia420' style="width: 100%;height: 550px; padding: 5px; overflow-y: auto;">
                    <?php
                    //Se não retorna nada, aparare alerta
                    if (mysqli_num_rows($sqlUsuario) == 0) {
                        echo "<div class='alert alert-info'>Nenhum usuário cadastrado.</div>";
                    } else {
                        //Exibe os usuários cadastrados
                        while ($sqlUsuarioAdm = mysqli_fetch_assoc($sqlUsuario)) {
                            echo "
                                <hr>
                                <div class='divPergunta-Tutor'>
                                    <div class='nome-descricao'>
                                        <i class='bi bi-person-circle'></i>
                                        <div class='conteudo'>
                                            <p style='font-size: 40px; display:flex; justify-content: left;'>{$sqlUsuarioAdm['Nome']}</p>
                                        </div>
                                    </div>
                                        <div class='conteudo' style = 'gap: 12px;'>
                                            <span>Telefone: {$sqlUsuarioAdm['Telefone']}</span>
                                            <span>Email: {$sqlUsuarioAdm['Email']}</span>
                                        </div>
                                    
                                        <div class='conteudo' style = 'gap: 12px;'>
                                            <a style='color: white !important; ' href='deletarUsuario.php?Id_Usuario={$sqlUsuarioAdm['Id_Usuario']}'>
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