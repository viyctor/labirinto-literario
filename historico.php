<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header('Location: login.php');
  exit;
}
date_default_timezone_set('America/Bahia');
include 'banco/cons.php';
require_once 'banco/DLL.php';

$login = $_SESSION['usuario'];
$conn = conectar($server, $user, $password, $db);

// Pedidos do usuário, do mais recente para o mais antigo, já com os itens de cada um.
$stmt = $conn->prepare("SELECT v.id, v.numero_venda, v.data_hora, v.forma_pagamento, v.total,
                               i.titulo, i.autor, i.preco, i.quantidade
                        FROM vendas v
                        LEFT JOIN venda_itens i ON i.venda_id = v.id
                        WHERE v.login = ?
                        ORDER BY v.data_hora DESC, v.id DESC, i.id ASC");
$stmt->bind_param('s', $login);
$stmt->execute();
$resultado = $stmt->get_result();

$pedidos = [];
while ($linha = $resultado->fetch_assoc()) {
  $id = $linha['id'];
  if (!isset($pedidos[$id])) {
    $pedidos[$id] = [
      'numero'    => $linha['numero_venda'],
      'data_hora' => $linha['data_hora'],
      'pagamento' => $linha['forma_pagamento'],
      'total'     => $linha['total'],
      'itens'     => [],
    ];
  }
  if ($linha['titulo'] !== null) {
    $pedidos[$id]['itens'][] = [
      'titulo'     => $linha['titulo'],
      'autor'      => $linha['autor'],
      'preco'      => $linha['preco'],
      'quantidade' => $linha['quantidade'],
    ];
  }
}
$stmt->close();
$conn->close();

$moeda = function ($valor) {
  return 'R$ ' . number_format((float) $valor, 2, ',', '.');
};
$total_gasto = 0;
foreach ($pedidos as $p) {
  $total_gasto += (float) $p['total'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Minhas compras - Labirinto Literário</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/geral.css">
  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/perfil.css">
</head>

<body class="perfil-pagina">
  <div class="estrelas-camada estrelas-fundo" id="starsLayer"></div>
  <nav class="barra-navegacao">
    <div class="nav-interno"><a href="index.php" class="logo"><img src="img/icons/1.png" alt="Labirinto Literário" class="logo-imagem"></a>
      <div class="perfil-nav-links"><a href="index.php" class="botao-nav">Voltar à vitrine</a><a href="perfil.php" class="botao-nav">Meu perfil</a><a href="sair.php" class="botao-nav">Sair</a></div>
    </div>
  </nav>
  <main class="perfil-conteudo">
    <section class="perfil-card">
      <div class="perfil-titulo">
        <h1>Minhas compras</h1>
        <?php if (count($pedidos) > 0): ?>
          <p><?= count($pedidos) ?> <?= count($pedidos) === 1 ? 'pedido' : 'pedidos' ?> • Total gasto: <?= $moeda($total_gasto) ?></p>
        <?php else: ?>
          <p>O histórico dos seus pedidos aparece aqui.</p>
        <?php endif; ?>
      </div>

      <?php if (count($pedidos) === 0): ?>
        <div class="historico-vazio">
          <p>Você ainda não fez nenhuma compra.</p>
          <a href="index.php" class="perfil-salvar">Ver a vitrine</a>
        </div>
      <?php else: ?>
        <div class="historico-lista">
          <?php foreach ($pedidos as $p): ?>
            <article class="historico-pedido">
              <header class="historico-cabecalho">
                <div>
                  <span class="historico-numero">Pedido <?= htmlspecialchars($p['numero']) ?></span>
                  <span class="historico-data">
                    <?php if ($p['data_hora']): ?>
                      <?= date('d/m/Y', strtotime($p['data_hora'])) ?> às <?= date('H:i', strtotime($p['data_hora'])) ?>
                    <?php else: ?>
                      Data não registrada
                    <?php endif; ?>
                  </span>
                </div>
                <div class="historico-total"><?= $moeda($p['total']) ?></div>
              </header>
              <ul class="historico-itens">
                <?php foreach ($p['itens'] as $item): ?>
                  <li class="historico-item">
                    <span class="historico-item-info"><strong><?= htmlspecialchars($item['titulo']) ?></strong> <small><?= htmlspecialchars($item['autor'] ?? '') ?></small></span>
                    <span class="historico-item-valor"><?= (int) $item['quantidade'] ?> × <?= $moeda($item['preco']) ?></span>
                  </li>
                <?php endforeach; ?>
              </ul>
              <p class="historico-pagamento">Pagamento: <?= htmlspecialchars($p['pagamento'] ?? 'Não informado') ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </section>
  </main>
  <script src="js/estrelas.js"></script>
  <script>criarEstrelas('starsLayer', 100);</script>
</body>

</html>
