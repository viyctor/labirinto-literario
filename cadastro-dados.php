<?php
session_start();
$erro = '';
if (isset($_SESSION['cadastro_erro'])) {
    $erro = $_SESSION['cadastro_erro'];
    unset($_SESSION['cadastro_erro']);
}
$antigo = [];
if (isset($_SESSION['cadastro_antigo'])) {
    $antigo = $_SESSION['cadastro_antigo'];
    unset($_SESSION['cadastro_antigo']);
}
function antigo($campo) {
    global $antigo;
    if (isset($antigo[$campo])) { return htmlspecialchars($antigo[$campo]); }
    return '';
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width,initial-scale=1.0"/>
  <title>Cadastro - Labirinto Literário</title>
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
    </div>
    <div class="etapa-indicador">
      <div class="etapa ativo">1</div>
      <div class="etapa-linha"></div>
      <div class="etapa">2</div>
    </div>
    <h2>Dados Pessoais</h2>
    <?php if ($erro): ?>
      <div class="alerta alerta-erro"><?php echo htmlspecialchars($erro) ?></div>
    <?php endif; ?>
    <form action="salvar-usuario.php" method="POST" enctype="multipart/form-data" id="form1">
      <div class="grupo-formulario">
        <label><img src="img/icons/22.png" alt="Nome" class="icone-pp"> Nome Completo *</label>
        <input type="text" name="nome" required placeholder="Seu nome completo" value="<?= antigo('nome') ?>">
      </div>
      <div class="grupo-formulario">
        <label>E-mail *</label>
        <input type="email" name="email" required maxlength="150" placeholder="seu-email@exemplo.com" value="<?= antigo('email') ?>">
      </div>
      <div class="grupo-formulario">
        <label>Foto de perfil (opcional)</label>
        <input type="file" name="foto" id="foto" accept="image/jpeg,image/png,image/webp">
        <small>JPG, PNG ou WEBP. Máximo de 2 MB.</small>
        <img id="previaFoto" alt="Prévia da foto escolhida" style="display:none;width:164px;height:164px;object-fit:cover;border-radius:8px;border:1px solid #1e3a5f;margin-top:0.75rem">
      </div>
      <div class="grupo-formulario">
        <label><img src="img/icons/23.png" alt="CPF" class="icone-pp"> CPF *</label>
        <input type="text" name="cpf" required placeholder="000.000.000-00" maxlength="14" id="cpf" value="<?= antigo('cpf') ?>">
      </div>
      <div class="grupo-formulario">
        <label><img src="img/icons/24.png" alt="Endereço" class="icone-pp"> Endereço *</label>
        <input type="text" name="endereco" required placeholder="Rua, número, complemento" value="<?= antigo('endereco') ?>">
      </div>
      <div class="linha-formulario">
        <div class="grupo-formulario">
          <label><img src="img/icons/24.png" alt="Bairro" class="icone-pp"> Bairro *</label>
          <input type="text" name="bairro" required placeholder="Bairro" value="<?= antigo('bairro') ?>">
        </div>
        <div class="grupo-formulario">
          <label><img src="img/icons/25.png" alt="CEP" class="icone-pp"> CEP *</label>
          <input type="text" name="cep" required placeholder="00000-000" maxlength="9" id="cep" value="<?= antigo('cep') ?>">
        </div>
      </div>
      <div class="linha-formulario">
        <div class="grupo-formulario">
          <label><img src="img/icons/24.png" alt="Cidade" class="icone-pp"> Cidade *</label>
          <input type="text" name="cidade" required placeholder="Cidade" value="<?= antigo('cidade') ?>">
        </div>
        <div class="grupo-formulario">
          <label><img src="img/icons/25.png" alt="Estado" class="icone-pp"> Estado *</label>
          <select name="estado" required>
            <option value="">UF</option>
            <?php
            $estados = ['AC','AL','AP','AM','BA','CE','DF','ES','GO','MA','MT','MS','MG','PA','PB','PR','PE','PI','RJ','RN','RS','RO','RR','SC','SP','SE','TO'];
            foreach ($estados as $uf):
            ?>
            <option value="<?=$uf?>"<?php if (antigo('estado') === $uf) echo ' selected'; ?>><?=$uf?></option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <button type="submit" name="B1" class="botao-enviar">Próximo →</button>
    </form>
    <div class="autenticacao-links">Já tem conta? <a href="login.php">Entrar</a></div>
  </div>
  <script>
    // Mostra a foto escolhida logo abaixo do campo, antes de enviar o formulário.
    document.getElementById('foto').addEventListener('change', function(e) {
      const previa = document.getElementById('previaFoto');
      if (previa.src.indexOf('blob:') === 0) { URL.revokeObjectURL(previa.src); }
      const arquivo = e.target.files[0];
      if (arquivo && arquivo.type.indexOf('image/') === 0) {
        previa.src = URL.createObjectURL(arquivo);
        previa.style.display = 'block';
      } else {
        previa.removeAttribute('src');
        previa.style.display = 'none';
      }
    });
    document.getElementById('cpf').addEventListener('input', function(e) {
      let v = e.target.value.replace(/\D/g,'');
      v = v.replace(/(\d{3})(\d)/,'$1.$2');
      v = v.replace(/(\d{3})(\d)/,'$1.$2');
      v = v.replace(/(\d{3})(\d{1,2})$/,'$1-$2');
      e.target.value = v;
    });
    document.getElementById('cep').addEventListener('input', function(e) {
      let v = e.target.value.replace(/\D/g,'');
      v = v.replace(/(\d{5})(\d)/,'$1-$2');
      e.target.value = v;
    });

  </script>
  <script src="js/estrelas.js"></script>
  <script>criarEstrelas('starsLayer', 100);</script>
</body>
</html>