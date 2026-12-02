<?php
session_start();
if (!isset($_SESSION['usuario'])) { header('Location: index.php'); exit; }
$numero = '---';
$aviso_email = '';
if (isset($_SESSION['email_pedido'])) {
    $info_email = $_SESSION['email_pedido'];
    unset($_SESSION['email_pedido']);
    if ($info_email['status'] === 'enviado') {
        $aviso_email = 'Enviamos os detalhes do pedido para <strong>' . htmlspecialchars($info_email['email']) . '</strong>. Se não chegar, confira a caixa de spam.';
    } elseif ($info_email['status'] === 'falha') {
        $aviso_email = 'Seu pedido foi registrado, mas não foi possível enviar o e-mail de confirmação agora. Guarde o número do pedido.';
    } else {
        $aviso_email = 'Seu pedido foi registrado. <a href="perfil.php">Cadastre um e-mail no seu perfil</a> para receber as confirmações.';
    }
}
if (isset($_GET['num'])) {
    $numero = htmlspecialchars($_GET['num']);
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Compra Confirmada - Labirinto Literário</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;0,900;1,400&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/geral.css">
    <link rel="stylesheet" href="css/autenticacao.css">
  <style>
    .sucesso-conteudo { text-align:center; padding: 4rem 2rem; }
    .icone-sucesso { font-size: 5rem; animation: pop 0.5s ease-out both; }
    @keyframes pop { 0%{transform:scale(0)} 80%{transform:scale(1.15)} 100%{transform:scale(1)} }
    .sucesso-conteudo h1 { font-family:'Playfair Display',serif; font-size:2rem; margin:1rem 0 0.5rem; color:#00c8ff; }
    .sucesso-conteudo p { color:#5a9abf; font-size:1rem; line-height:1.6; }
    .numero-pedido { background:#00c8ff; color:#7de8ff; padding:0.5rem 1.5rem; border-radius:100px; display:inline-block; margin:1rem 0; font-weight:700; font-size:1.1rem; letter-spacing:0.05em; }
  </style>
</head>
<body class="autenticacao-pagina" style="background:#030f22">
  <div class="autenticacao-caixa" style="max-width:480px;text-align:center">
    <div class="sucesso-conteudo">
      <div class="icone-sucesso"><img src="img/icons/21.png" alt="Sucesso" class="icone-gg"></div>
      <h1>Compra Confirmada!</h1>
      <p>Obrigado pela sua compra na <strong>Labirinto Literário</strong>, <?php if (isset($_SESSION['usuario_nome'])) { echo htmlspecialchars($_SESSION['usuario_nome']); } else { echo htmlspecialchars($_SESSION['usuario']); } ?>!</p>
      <div class="numero-pedido">Pedido <?php echo $numero ?></div>
      <?php if ($aviso_email !== ''): ?>
      <p style="margin-top:0.5rem"><?php echo $aviso_email ?></p>
      <?php endif; ?>
      <a href="index.php" class="botao-enviar" style="display:inline-block;margin-top:1.5rem;text-decoration:none;padding:0.9rem 2rem;border-radius:100px">
        Continuar Comprando
      </a>
      <p style="margin-top:1.2rem"><a href="historico.php" style="color:#7de8ff">Ver minhas compras</a></p>
    </div>
  </div>
  <script>sessionStorage.removeItem('carrinho_labirinto');</script>
</body>
</html>