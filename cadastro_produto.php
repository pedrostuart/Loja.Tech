<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="img/tech_icon.ico" type="image/x-icon">
    <title>LojaTech Tecnologias e mais</title>
    <link rel="stylesheet" href="icofont/icofont.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/menu.css">
    <link rel="stylesheet" href="css/footer.css">
    <link rel="stylesheet" href="css/produtos.css">
    <link rel="stylesheet" href="css/carrinho.css">
    <link rel="stylesheet" href="css/form.css">
    <style>
        textarea {
            width: 100%;
            text-indent: .5rem;
            outline: 0;
            border: none;
            box-shadow: 1px 1px 2px rgba(51, 51, 51, 0.5);
        }
    </style>
</head>

<body>
    <header>
        <?php
        include_once "menu.php";

        $msg = "";
        if(isset($_GET['msg']) && $_GET['msg'] == "OK") {
            $msg = "Cadastro efetuado com sucesso!";
        } else {
            $msg = "Erro: Não foi cadastrado!";
        }
        ?>
    </header>
    <main>
        <div class="conteudo_central">
            <section class="formulario_geral">
                <form method="post" action="processar_cadastro.php" id="form_cadastro" enctype="multipart/form-data">
                    <h1>Cadastrar produto</h1>
                    <div class="form_grupo">
                        <label for="nome">Nome</label>
                        <input type="text" name="nome" id="nome" class="form_input">
                    </div>
                    <div class="form_grupo">
                        <label for="descricao">Descrição do produto</label>
                        <textarea name="descricao" id="descricao" rows="4"></textarea>
                    </div>
                    <div class="form_grupo">
                        <label for="valor">Valor</label>
                        <input type="number" name="valor" id="valor" class="form_input" step="0.01">
                    </div>
                    <div class="form_grupo">
                        <label for="foto">foto</label>
                        <input type="file" name="foto" id="foto" class="form_input">
                    </div>
                    <div class="form_grupo">
                        <button type="submit" class="form_btn">CADASTRAR</button>
                    </div>
                    <div>
                        <?php
                            echo $msg;
                        ?>
                    </div>
                </form>
            </section>
        </div>
    </main>
    <?php
    include_once "footer.php";
    ?>
    <script src="js/menu.js"></script>
</body>

</html>