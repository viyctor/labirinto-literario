<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header('Location: login.php');
  exit;
}

// Token que impede outro site de enviar este formulário em nome do usuário.
if (empty($_SESSION['csrf_senha'])) {
  $_SESSION['csrf_senha'] = bin2hex(random_bytes(32));
}

$mensagem = $_SESSION['senha_msg'] ?? '';
unset($_SESSION['senha_msg']);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Alterar senha - Labirinto Literário</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/geral.css">
  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/perfil.css">
</head>

<body class="perfil-pagina">
  <div class="estrelas-camada estrelas-fundo" id="starsLayer"></div>
  <nav class="barra-navegacao">
    <div class="nav-interno"><a href="index.php" class="logo"><img src="img/icons/1.png" alt="Labirinto Literário" class="logo-imagem"></a>
      <div class="perfil-nav-links"><a href="perfil.php" class="botao-nav">Meu perfil</a><a href="historico.php" class="botao-nav">Minhas compras</a><a href="sair.php" class="botao-nav">Sair</a></div>
    </div>
  </nav>
  <main class="perfil-conteudo">
    <section class="perfil-card">
      <div class="perfil-titulo">
        <h1>Alterar senha</h1>
        <p>Informe a senha atual e escolha uma nova.</p>
      </div>
      <?php if ($mensagem): ?><div class="perfil-mensagem perfil-mensagem-erro"><?= htmlspecialchars($mensagem) ?></div><?php endif; ?>
      <form action="processa-senha.php" method="POST" id="formSenha">
        <input type="hidden" name="csrf_senha" value="<?= htmlspecialchars($_SESSION['csrf_senha']) ?>">
        <div class="perfil-campos">
          <div class="grupo-formulario"><label for="senha_atual">Senha atual</label><input type="password" name="senha_atual" id="senha_atual" required autocomplete="current-password"></div>
          <div class="grupo-formulario"><label for="senha_nova">Nova senha</label><input type="password" name="senha_nova" id="senha_nova" required minlength="6" autocomplete="new-password" placeholder="Mínimo 6 caracteres"></div>
          <div class="grupo-formulario"><label for="senha_nova2">Repita a nova senha</label><input type="password" name="senha_nova2" id="senha_nova2" required minlength="6" autocomplete="new-password"></div>
          <small>Ao alterar a senha, enviaremos um aviso para o e-mail cadastrado no seu perfil.</small>
        </div>
        <div class="perfil-acoes"><a href="perfil.php" class="perfil-cancelar">Cancelar</a><button type="submit" class="perfil-salvar">Alterar senha</button></div>
      </form>
    </section>
  </main>
  <script>
    // Confere no navegador antes de enviar (o servidor confere de novo).
    document.getElementById('formSenha').addEventListener('submit', function(e) {
      var nova = document.getElementById('senha_nova').value;
      var nova2 = document.getElementById('senha_nova2').value;
      if (nova !== nova2) {
        alert('As senhas novas não coincidem.');
        e.preventDefault();
      }
    });
  </script>
  <script src="js/estrelas.js"></script>
  <script>criarEstrelas('starsLayer', 100);</script>
</body>

</html>
