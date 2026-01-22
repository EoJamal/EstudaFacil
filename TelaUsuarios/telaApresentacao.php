<?php
    // Inclui arquivo de proteção que verifica se usuário está logado
    include_once("../Login/protegeTela.php");
?>

<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estuda Fácil - Bem-Vindo</title>
    <link rel="stylesheet" href="../css/styles.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>

<body>
    <div class="containerPai">
        <div class="containerPrincipal">
            <div class="BemVindo">
                    <h1>Bem-vindo ao<br> Estuda Fácil</h1>
                <div id="txtBemVindo">
                Seja muito bem-vindo ao Estuda Fácil, um site criado com o objetivo de tornar o aprendizado mais leve, acessível e eficiente para todos os estudantes que buscam melhorar seu desempenho escolar, o Estuda Fácil nasceu da vontade de ajudar colegas e outros estudantes a enfrentarem os desafios da vida escolar de forma mais tranquila, com dicas, tutoriais, resumos, videoaulas e orientações sobre as principais disciplinas.  O conteúdo foi pensado com carinho e dedicação, sempre com foco em facilitar o entendimento de temas complexos, estimular a organização dos estudos e oferecer suporte no preparo para provas, trabalhos e vestibulares. Nosso compromisso é com a educação e o compartilhamento do conhecimento, mostrando que estudar pode, sim, ser mais simples e até divertido. Esperamos que o Estuda Fácil te ajude a conquistar suas metas e a trilhar um caminho de sucesso nos estudos!
                </div>
                <a href="../TelaUsuarios/telaForum.php"><button type="submit">Continuar</button></a>
            </div>
        </div>
    </div>
</body>
</html>