<?php
session_start();
$erro = '';
if (isset($_SESSION['login_erro'])) {
    $erro = $_SESSION['login_erro'];
    unset($_SESSION['login_erro']);
}
if (isset($_SESSION['usuario'])) {
    header('Location: index.php');
    exit;
}
$proximo = 'vitrine';
if (isset($_GET['proximo'])) {
    $proximo = htmlspecialchars($_GET['proximo']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Entrar - Labirinto Literário</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/geral.css">
    <link rel="stylesheet" href="css/autenticacao.css">
</head>
<body class="autenticacao-pagina">
  <div class="estrelas-camada estrelas-fundo" id="starsLayer"></div>
  <div class="autenticacao-caixa">
    <div class="autenticacao-logo">
      <a href="index.php" style="text-decoration:none"><img src="img/icons/1.png" alt="Labirinto Literário" class="autenticacao-logo-imagem"></a>
      <p>Acesse sua conta para continuar</p>
    </div>
    <h2>Entrar</h2>
    <?php if($erro): ?>
      <div class="alerta alerta-erro"><?php echo htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <form method="POST" action="processa-entrar.php">
      <input type="hidden" name="proximo" value="<?php echo $proximo ?>">
      <div class="grupo-formulario">
        <label><img src="img/icons/22.png" alt="Usuário" class="icone-pp"> Login</label>
        <input type="text" name="login" required placeholder="Seu usuário" value="<?php if (isset($_POST['login'])) { echo htmlspecialchars($_POST['login']); } ?>">
      </div>
      <div class="grupo-formulario">
        <label><img src="img/icons/26.png" alt="Senha" class="icone-pp"> Senha</label>
        <input type="password" name="senha" required placeholder="Sua senha">
      </div>
      <button type="submit" name="B1" class="botao-enviar">Entrar</button>
    </form>
    <div class="autenticacao-links">
      Não tem conta? <a href="cadastro-dados.php">Cadastre-se</a>
    </div>
    <div class="autenticacao-links" style="margin-top:0.5rem">
      <a href="index.php">← Voltar à loja</a>
    </div>
  </div>
  <script src="js/estrelas.js"></script>
  <script>criarEstrelas('starsLayer', 100);</script>
</body>
</html>