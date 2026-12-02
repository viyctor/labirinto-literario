<?php
session_start();
if (!isset($_SESSION['usuario'])) {
  header('Location: login.php');
  exit;
}
require_once 'banco/cons.php';
$conn = new mysqli($server, $user, $password, $db, 3307);
if ($conn->connect_error) {
  die('Não foi possível conectar ao banco.');
}
$conn->set_charset('utf8mb4');
$stmt = $conn->prepare('SELECT u.nome,u.cpf,u.endereco,u.bairro,u.cidade,u.estado,u.cep,u.email,u.foto FROM usuarios u INNER JOIN acesso a ON a.cpf=u.cpf WHERE a.login=?');
$stmt->bind_param('s', $_SESSION['usuario']);
$stmt->execute();
$dados = $stmt->get_result()->fetch_assoc();
$stmt->close();
$conn->close();
if (!$dados) {
  die('Dados de perfil não encontrados.');
}
$mensagem = $_SESSION['perfil_msg'] ?? '';

if (empty($_SESSION['csrf_excluir'])) {
  $_SESSION['csrf_excluir'] = bin2hex(random_bytes(32));
}
unset($_SESSION['perfil_msg']);
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Meu perfil - Labirinto Literário</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/geral.css">
  <link rel="stylesheet" href="css/navbar.css">
  <link rel="stylesheet" href="css/perfil.css">
</head>

<body class="perfil-pagina">
  <div class="estrelas-camada estrelas-fundo" id="starsLayer"></div>
  <nav class="barra-navegacao">
    <div class="nav-interno"><a href="index.php" class="logo"><img src="img/icons/1.png" alt="Labirinto Literário" class="logo-imagem"></a>
      <div class="perfil-nav-links"><a href="index.php" class="botao-nav">Voltar à vitrine</a><a href="historico.php" class="botao-nav">Minhas compras</a><a href="sair.php" class="botao-nav">Sair</a></div>
    </div>
  </nav>
  <main class="perfil-conteudo">
    <section class="perfil-card">
      <div class="perfil-titulo"><img src="img/icons/1.png" alt="Labirinto Literário" class="perfil-icone">
        <h1>Meu perfil</h1>
        <p>Gerencie seus dados e preferências.</p>
      </div>
      <div class="perfil-atalhos"><a href="historico.php" class="perfil-atalho">Histórico de compras</a><a href="alterar-senha.php" class="perfil-atalho">Alterar senha</a></div>
      <?php if ($mensagem): ?><div class="perfil-mensagem"><?= htmlspecialchars($mensagem) ?></div><?php endif; ?>
      <form action="processa-perfil.php" method="POST" enctype="multipart/form-data">
        <div class="perfil-foto-secao">
          <div class="perfil-foto-previa"><?php if (!empty($dados['foto']) && file_exists($dados['foto'])): ?><img src="<?= htmlspecialchars($dados['foto']) ?>" alt="Foto atual"><?php else: ?><span><?= htmlspecialchars(mb_substr($dados['nome'], 0, 1)) ?></span><?php endif; ?></div>
          <div class="foto-texto"><label for="foto">Alterar foto de perfil</label><input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp"><small>JPG, PNG ou WEBP • até 2 MB. Opcional.</small></div>
        </div>
        <div class="perfil-campos">
          <div class="grupo-formulario"><label>Nome completo</label><input name="nome" required maxlength="150" value="<?= htmlspecialchars($dados['nome']) ?>"></div>
          <div class="grupo-formulario"><label>Endereço</label><input name="endereco" required value="<?= htmlspecialchars($dados['endereco']) ?>"></div>
          <div class="linha-formulario">
            <div class="grupo-formulario"><label>Bairro</label><input name="bairro" required value="<?= htmlspecialchars($dados['bairro']) ?>"></div>
            <div class="grupo-formulario"><label>CEP</label><input name="cep" required maxlength="9" value="<?= htmlspecialchars($dados['cep']) ?>"></div>
          </div>
          <div class="linha-formulario">
            <div class="grupo-formulario"><label>Cidade</label><input name="cidade" required value="<?= htmlspecialchars($dados['cidade']) ?>"></div>
            <div class="grupo-formulario"><label>Estado (UF)</label><input name="estado" required maxlength="2" value="<?= htmlspecialchars($dados['estado']) ?>"></div>
          </div>
          <div class="grupo-formulario"><label>E-mail</label><input type="email" name="email" required maxlength="150" value="<?= htmlspecialchars($dados['email'] ?? '') ?>"></div>
          <div class="grupo-formulario"><label>CPF</label><input value="<?= htmlspecialchars($dados['cpf']) ?>" disabled><small>O CPF não pode ser alterado nesta página.</small></div>
        </div>
        <div class="perfil-acoes"><a href="index.php" class="perfil-cancelar">Cancelar</a><button type="submit" class="perfil-salvar">Salvar alterações</button></div>
      </form>
      <div class="conta-zona-perigo">
        <button type="button" class="perfil-excluir"
          onclick="document.getElementById('confirmar-exclusao').style.display='block'">
          Excluir minha conta
        </button>
        <div id="confirmar-exclusao" style="display:none;">
          <p>
            Tem certeza de que deseja excluir sua conta?
            Todos os seus dados e histórico de compras serão apagados
            permanentemente.
          </p>
          <form action="excluir-conta.php" method="POST">
            <input type="hidden" name="csrf_excluir"
              value="<?= htmlspecialchars($_SESSION['csrf_excluir']) ?>">
            <button type="submit" class="perfil-excluir-confirmar">
              Sim, excluir permanentemente
            </button>
            <button type="button" class="perfil-excluir-cancelar"
              onclick="document.getElementById('confirmar-exclusao').style.display='none'">
              Cancelar
            </button>
          </form>
        </div>
      </div>
      <script>
        // Ao escolher uma nova foto, mostra a nova no lugar da foto que tava (ainda não salva).
        document.getElementById('foto').addEventListener('change', function(e) {
          var caixa = document.querySelector('.perfil-foto-previa');
          var arquivo = e.target.files[0];
          if (arquivo && arquivo.type.indexOf('image/') === 0) {
            caixa.innerHTML = '';
            var img = document.createElement('img');
            img.alt = 'Prévia da foto escolhida';
            img.src = URL.createObjectURL(arquivo);
            caixa.appendChild(img);
          }
        });
      </script>
    </section>
  </main>
  <script src="js/estrelas.js"></script>
  <script>criarEstrelas('starsLayer', 100);</script>
</body>

</html>