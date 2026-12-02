<?php
session_start();
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Labirinto Literário</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,700;0,900;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/geral.css">
    <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/perfil.css">
    <link rel="stylesheet" href="css/hero.css">
    <link rel="stylesheet" href="css/catalogo.css">
    <link rel="stylesheet" href="css/modals.css">
    <link rel="stylesheet" href="css/rodape.css">
</head>
<body>
<nav class="barra-navegacao">
  <div class="nav-interno">
    <a href="index.php" class="logo">
      <img src="img/icons/1.png" alt="Logo" class="logo-imagem">
    </a>
    <div class="nav-busca">
      <input type="text" id="searchInput" placeholder="Buscar livro, autor ou categoria..." />
      <button onclick="buscarLivros()"><img src="img/icons/3.png" alt="Buscar" class="icone-p"></button>
    </div>
    <div class="nav-links">
      <?php if(isset($_SESSION['usuario'])): ?>
        <a href="perfil.php" class="nav-perfil-link" title="Meu perfil">
          <?php if(!empty($_SESSION['foto']) && file_exists($_SESSION['foto'])): ?>
            <img src="<?php echo htmlspecialchars($_SESSION['foto']); ?>" alt="Foto de perfil" class="nav-avatar">
          <?php else: ?>
            <span class="nav-avatar nav-avatar-reserva"><?php echo htmlspecialchars(mb_substr($_SESSION['usuario_nome'] ?? $_SESSION['usuario'], 0, 1)); ?></span>
          <?php endif; ?>
        </a>
        <a href="perfil.php" class="nav-usuario nav-perfil-nome">Olá, <?php echo htmlspecialchars($_SESSION['usuario_nome'] ?? $_SESSION['usuario']); ?></a>
        <a href="historico.php" class="botao-nav">Minhas compras</a>
        <a href="sair.php" class="botao-nav"><img src="img/icons/6.png" alt="Sair" class="icone-p"> Sair</a>
      <?php else: ?>
        <a href="login.php" class="botao-nav"><img src="img/icons/4.png" alt="Entrar" class="icone-p"> Entrar</a>
        <a href="cadastro-dados.php" class="botao-nav botao-primario"><img src="img/icons/5.png" alt="Cadastrar" class="icone-p"> Cadastrar</a>
      <?php endif; ?>
      <a href="#" class="botao-carrinho" id="cartBtn"><img src="img/icons/2.png" alt="Carrinho" class="icone-p"> <span id="cartCount">0</span></a>
    </div>
  </div>
</nav>
<section class="banner">
  <div class="banner-fundo"></div>
  <div class="estrelas-camada" id="starsLayer"></div>
  <div class="banner-conteudo">
    <div class="banner-selo"><img src="img/icons/7.png" alt="Pré-venda" class="icone-p"> PRÉ-VENDA DISPONÍVEL</div>
    <h1 class="banner-titulo">
      Uma duologia está prestes a começar.<br>
      <em>Um Cardo-Azul</em>
    </h1>
    <p class="banner-subtitulo">Pré-venda disponível agora - primeiro romance de Helaine Araújo. Reserve o seu e receba no dia do lançamento.</p>
    <div class="banner-selo-promo">
      <img src="img/icons/7.png" alt="Promo" class="icone-pp"> Compre o Físico na pré-venda e ganhe o Kindle <strong>de graça!</strong>
    </div>
    <div class="banner-opcoes-compra">
      <div class="opcao-compra">
        <button class="botao-banner-primario" onclick="aoClicarComprarAgoraComDados('Um Cardo-Azul (Físico)','Helaine Araújo','R$ 120,00','Romance Fantasia')">
          Reservar - R$ 120,00
        </button>
      </div>
    </div>
    <div class="banner-acoes" style="margin-top:1rem">
      <button class="botao-banner-secundario" onclick="rolarPara('catalogo')">Ver Catálogo</button>
    </div>
    <div class="banner-meta">
      <span><img src="img/icons/10.png" alt="Lançamento" class="icone-pp"> Lançamento em breve</span>
      <span><img src="img/icons/8.png" alt="Entrega" class="icone-pp"> Entrega no dia do lançamento</span>
      <span><img src="img/icons/9.png" alt="Seguro" class="icone-pp"> Compra segura</span>
    </div>
  </div>
  <div class="banner-visual">
    <div class="banner-livros-vitrine">
      <div class="banner-livro-item banner-livro-principal" onclick="abrirModalCardoAzul()" style="cursor:pointer;">
        <img src="img/cardo-azul-fisico.jpg" alt="Um Cardo-Azul - Capa Física">
      </div>
      <div class="banner-livro-mais">
        <img src="img/icons/14.png" alt="+" class="icone-mais-promo">
      </div>
      <div class="banner-livro-item banner-livro-kindle">
        <img src="img/cardo-azul-kindle.png" alt="Um Cardo-Azul - Kindle">
      </div>
    </div>
  </div>
</section>
<section class="barra-categorias" id="catalogo">
  <div class="container">
    <h2 class="titulo-secao">Categorias</h2>
    <div class="categoria-botoes">
      <button class="categoria-botao ativo" onclick="filtrarCategoria('all')">Todos</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Romance')">Romance</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Romance Fantasia')">Romance Fantasia</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Contos')">Contos</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Ficção Cristã')">Ficção Cristã</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Ficção Científica')">Ficção Científica</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Suspense')">Suspense</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Fantasia Medieval')">Fantasia Medieval</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Fantasia Urbana')">Fantasia Urbana</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Clássicos')">Clássicos</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Horror')">Horror</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Distopia')">Distopia</button>
      <button class="categoria-botao" onclick="filtrarCategoria('Novela')">Novela</button>
    </div>
  </div>
</section>
<section class="produtos-secao">
  <div class="container">
    <div class="produtos-cabecalho">
      <h2 id="catalogTitle">Todo o Catálogo</h2>
      <p id="catalogCount"></p>
    </div>
    <div class="produtos-grade" id="productsGrid"></div>
  </div>
</section>
<div class="modal-fundo" id="cartModal">
  <div class="modal-caixa">
    <div class="modal-cabecalho">
      <h3><img src="img/icons/2.png" alt="Carrinho" class="icone-p"> Seu Carrinho</h3>
      <button onclick="fecharCarrinho()"><img src="img/icons/16.png" alt="Fechar" class="icone-p"></button>
    </div>
    <div class="modal-corpo" id="cartItems"></div>
    <div class="modal-rodape">
      <div class="carrinho-total">Total: <strong id="cartTotal">R$ 0,00</strong></div>
      <button class="botao-finalizar" onclick="finalizarCompra()">Finalizar Compra</button>
    </div>
  </div>
</div>
<footer class="rodape">
  <div class="rodape-interno">
    <div class="rodape-marca">
      <img src="img/icons/1.png" alt="Labirinto Literário" class="logo-rodape">
      <p>A sua livraria online com as melhores histórias do mundo.</p>
    </div>
    <div class="rodape-links">
      <h4>Navegação</h4>
      <a href="index.php">Início</a>
      <a href="login.php">Entrar</a>
      <a href="cadastro-dados.php">Cadastrar</a>
    </div>
    <div class="rodape-links">
      <h4>Atendimento</h4>
      <a href="#">Política de trocas</a>
      <a href="#">Frete e entrega</a>
      <a href="#">Contato</a>
    </div>
  </div>
  <div class="rodape-base">
    <p>© 2026 Labirinto Literário. Todos os direitos reservados.</p>
  </div>
</footer>
<div class="modal-livro-fundo" id="bookModal">
  <div class="modal-livro-caixa" id="bookModalBox">
    <button class="modal-livro-fechar" onclick="fecharModalLivro()"><img src="img/icons/16.png" alt="Fechar" class="icone-p"></button>
    <div class="modal-livro-topo">
      <div class="modal-livro-capa" id="modalCover"></div>
      <div class="modal-livro-info">
        <span class="modal-livro-categoria" id="modalCat"></span>
        <h2 class="modal-livro-titulo" id="modalTitulo"></h2>
        <p class="modal-livro-autor" id="modalAutor"></p>
        <div class="modal-livro-preco" id="modalPreco"></div>
        <div class="modal-livro-acoes">
          <button class="botao-modal-comprar" id="modalBtnComprar">Comprar Agora</button>
          <button class="botao-modal-carrinho" id="modalBtnCarrinho">+ Carrinho</button>
        </div>
      </div>
    </div>
    <div class="modal-livro-corpo">
      <div class="modal-livro-sinopse">
        <h4>Sinopse</h4>
        <p id="modalSinopse"></p>
      </div>
      <div class="modal-livro-ficha">
        <h4>Informações do Produto</h4>
        <div class="modal-livro-ficha-grade">
          <div class="ficha-item"><span class="ficha-rotulo">Editora</span><span class="ficha-valor" id="specEditora"></span></div>
          <div class="ficha-item"><span class="ficha-rotulo">Autor</span><span class="ficha-valor" id="specAutor"></span></div>
          <div class="ficha-item"><span class="ficha-rotulo">Data de Publicação</span><span class="ficha-valor" id="specPublicacao"></span></div>
          <div class="ficha-item"><span class="ficha-rotulo">Edição</span><span class="ficha-valor" id="specEdicao"></span></div>
          <div class="ficha-item"><span class="ficha-rotulo">Idioma</span><span class="ficha-valor" id="specIdioma"></span></div>
          <div class="ficha-item"><span class="ficha-rotulo">Número de Páginas</span><span class="ficha-valor" id="specPaginas"></span></div>
          <div class="ficha-item"><span class="ficha-rotulo">Peso</span><span class="ficha-valor" id="specPeso"></span></div>
          <div class="ficha-item"><span class="ficha-rotulo">Idade de Leitura</span><span class="ficha-valor" id="specIdade"></span></div>
        </div>
      </div>
    </div>
  </div>
</div>
<script>
(function(){
  const layer = document.getElementById('starsLayer');
  if(!layer) return;
  for(let i=0;i<120;i++){
    const s = document.createElement('div');
    s.className = 'estrela';
    s.style.cssText = `left:${Math.random()*100}%;top:${Math.random()*100}%;width:${Math.random()*2+1}px;height:${Math.random()*2+1}px;animation-delay:${Math.random()*4}s;animation-duration:${Math.random()*3+2}s`;
    layer.appendChild(s);
  }
})();
</script>
<script>
  <?php $logado = 'false'; ?>
  <?php if (isset($_SESSION['usuario'])): ?>
    <?php $logado = 'true'; ?>
  <?php endif; ?>
  const USUARIO_LOGADO = <?php echo $logado ?>;
</script>
<script src="js/main.js"></script>
</body>
</html>