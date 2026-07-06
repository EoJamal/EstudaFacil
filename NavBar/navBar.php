<div class='sideBar'>
    <div>
        <img src='../img/logo/logo_estudaFacil_semFundo.png' alt='Logo EstudaFácil'>
    </div>

    <?php
    if(isset($_SESSION['perfil'])) { 
        if($_SESSION['perfil'] == 'USER'){ 
            echo "
                <div class='itens'>
                    <ul>
                        <hr>
                        <a href='../TelaUsuarios/telaApresentacao.php'>
                            <li>Apresentação</li>
                        </a>

                        <hr>
                        <a href='../TelaUsuarios/telaForum.php'>
                            <li>Fórum</li>
                        </a>

                        <hr>
                        <a href='../TelaUsuarios/telaDisciplinasMaterial.php'>
                            <li>Materiais<br> Didáticos</li>
                        </a>

                        <hr>
                        <a href='../TelaUsuarios/telaMinhaArea.php'>
                            <li>Minha Área</li>
                        </a>
                    </ul>
                </div>
            ";
        }else{
            echo "<div class='itens'>
                <ul>
                    <hr>
                    <a href='../TelaUsuarios/telaApresentacao.php'>
                        <li>Apresentação</li>
                    </a>

                    <hr>
                    <a href='../TelaUsuarios/telaForum.php'>
                        <li>Fórum</li>
                    </a>

                    <hr>
                    <a href='../TelaUsuarios/telaDisciplinasMaterial.php'>
                        <li>Materiais<br> Didáticos</li>
                    </a>

                    <hr>
                    <a style='text-align: center; font-size: 12px !important;' href='../TelaAdm/telaInicialAdm.php'>
                        <li>Área do Adiministrador</li>
                    </a>
                </ul>
            </div>
            ";
        }
    
    }
        
        

    ?>
</div>