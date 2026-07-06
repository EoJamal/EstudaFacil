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
    <title>Estuda Fácil - Materiais Cadastrados</title>
</head>
<?php

?>

<body>
    <div class="containerPai">

        <?php
        // Inclui a barra de navegação
        include_once("../NavBar/navBar.php");

        //Instrucao  SQl que busca materiais, nome de quem publicou e nome da disciplina
        $sql = "SELECT md.Assunto, md.link, u.Nome, d.Nome AS Disciplina, md.Id_Material
                FROM Material_Didatico md
                LEFT JOIN Disciplina d ON md.Id_Disciplina = d.Id_Disciplina
                LEFT JOIN Usuario u ON md.Id_Usuario = u.Id_Usuario;   
        ";

        //Executa a instrucao SQL
        $sqlMaterial = mysqli_query($conexao, $sql);


        ?>
        <div class="telaGeral">

            <div class="filtro">
                <a href="../TelaAdm/telaInicialAdm.php" class="voltar">
                    <i class="bi bi-arrow-return-left"></i>
                </a>
            </div>
            <div class="telaPrincipal">
                <h1>Lista de Materiais</h1>
                <?php
                //Se não retorna nada, aparare alerta
                if (mysqli_num_rows($sqlMaterial) == 0) {
                    echo "<div class='alert alert-info'>Nenhum material cadastrado.</div>";
                } else {
                    //Exibe os materiais cadastrados
                    while ($sqlMateriais = mysqli_fetch_assoc($sqlMaterial)) {
                        echo "
                            <hr>
                            <div class='divPergunta-Tutor'>
                                <div class='nome-descricao'>
                                    <div class='conteudo'>
                                        <p style='font-size: 20px !important; display:flex; justify-content: left;'>Assunto: {$sqlMateriais['Assunto']}
                                        </p>
                                        <span>Disciplina: {$sqlMateriais['Disciplina']}</span>
                                    </div>
                                </div>
                                    <div class='conteudo' style = 'gap: 12px;'>
                                        <span>Publicao por: {$sqlMateriais['Nome']}</span>
                                        <span>Link: {$sqlMateriais['link']}</span>
                                    </div>
                                
                                    <div class='conteudo' style = 'gap: 12px;'>
                                        <a style='color: white !important;' href='deletarMaterial.php?Id_Material={$sqlMateriais['Id_Material']}'>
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
</body>
</html>