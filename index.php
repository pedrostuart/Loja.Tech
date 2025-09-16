<!DOCTYPE html>
<html lang="pt-br">

<head>
  <meta charset="UTF-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="shortcut icon" href="img/tech_icon.ico" type="image/x-icon" />
  <title>LojaTech Tecnologias e mais</title>
  <link rel="stylesheet" href="icofont/icofont.min.css" />
  <link
    rel="stylesheet"
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" />
  <link rel="stylesheet" href="css/style.css" />
  <link rel="stylesheet" href="css/menu.css" />
  <link rel="stylesheet" href="css/footer.css" />
  <link rel="stylesheet" href="css/produtos.css" />
</head>

<body>
  <header>
    <?php
    include_once "menu.php";
    ?>
    <section class="carrossel">
      <div class="imagem-container">
        <img src="img/carrossel.png" alt="Carrossel LojaTech" width="800" />
        <div class="legenda">
          <i class="icofont-duotone icofont-cart icofont-3x"></i>
          <span>
            <h1>Bem vindo à LojaTech</h1>
            <p>Satisfação a cada click</p>
          </span>
        </div>
      </div>
    </section>
  </header>
  <main>
    <div class="conteudo_central">
      <section id="produtos">
        <?php
        include_once "conexao.php";
        
        $sql = "SELECT * FROM produtos";
        $select = $conexao->prepare($sql);
        $select->execute();
      
        while($resultado = $select->fetch(PDO::FETCH_ASSOC)){
          $valor_org = $resultado['valor'];
          $valor_desconto = $valor_org * 0.8;
        echo '
          <div class="card">
            <div class="card-header">'.$resultado['nome'].'</div>
            <div class="card-body">
              <a href="detalhes_produto.php">
              <img src="img/celularA54.jfif" width="200" /></a>
            </div>
            <div class="card-footer">
              <div class="card-valor">R$ '.$valor_org.'</div>
              <div class="card-oferta">R$ '.$valor_desconto.'</div>
              <div class="btn-comprar">
                <a href="#">Comprar</a>
              </div>
              <div class="star">
                <span>&#9734;</span>
                <span>&#9734;</span>
                <span>&#9734;</span>
                <span>&#9734;</span>
                <span>&#9734;</span>
              </div>
            </div>
          </div>';          
        }
        ?>

      </section>
      <div class="btn_listar">
        <a href="lista_produtos.php">Listar Produtos</a>
      </div>
    </div>
  </main>
  <?php
  include_once "footer.php";
  ?>
  <script src="js/menu.js"></script>
</body>

</html>