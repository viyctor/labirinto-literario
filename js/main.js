let carrinho = JSON.parse(sessionStorage.getItem('carrinho_labirinto') || '[]');
let filtroAtual = 'all';
let LIVROS = [];

function carregarLivrosDoServidor() {
  fetch('listar-livros.php')
    .then(function(r) { return r.json(); })
    .then(function(data) {
      LIVROS = data;
      renderizarLivros(LIVROS);
      atualizarContadorCarrinho();
      if (USUARIO_LOGADO) executarIntencaoPendente();
    })
    .catch(function() {
      document.getElementById('productsGrid').innerHTML =
        '<div class="estado-vazio">Erro ao carregar livros do servidor.</div>';
    });
}

const TEMA_PADRAO = { fundo: '#020d1f', realce: '#00c8ff' };
const TEMAS_POR_CATEGORIA = {};

function temaDaCategoria(categoria) {
  if (TEMAS_POR_CATEGORIA[categoria]) {
    return TEMAS_POR_CATEGORIA[categoria];
  }
  return TEMA_PADRAO;
}

function coresDeTema(tema) {
  const fundoEscuro = tema.fundo.startsWith('#0') || tema.fundo === '#1c1917';
  let texto = '#1a1a1a';
  let subtexto = 'rgba(0,0,0,0.5)';
  if (fundoEscuro) {
    texto = '#fff';
    subtexto = 'rgba(255,255,255,0.6)';
  }
  return { texto: texto, subtexto: subtexto };
}

function renderizarLivros(lista) {
  const grid       = document.getElementById('productsGrid');
  const contador   = document.getElementById('catalogCount');

  let plural = '';
  if (lista.length !== 1) {
    plural = 's';
  }
  contador.textContent = `${lista.length} livro${plural} encontrado${plural}`;

  if (lista.length === 0) {
    grid.innerHTML = `<div class="estado-vazio">Nenhum livro encontrado.</div>`;
    return;
  }

  let html = '';
  for (let i = 0; i < lista.length; i++) {
    html += montarCardLivro(lista[i]);
  }
  grid.innerHTML = html;
}

function montarCardLivro(livro) {
  const tema  = temaDaCategoria(livro.categoria);
  const cores = coresDeTema(tema);
  let capa = `<div class="titulo-capa">${livro.titulo}</div>`;
  if (livro.imagem) {
    capa = `<img src="img/capas/${livro.imagem}" alt="${livro.titulo}" style="width:100%;height:100%;object-fit:cover;border-radius:4px;">`;
  }

  let classeDestaque = '';
  let badgeDestaque = '';
  if (livro.destaque) {
    classeDestaque = 'destaque';
    badgeDestaque = '<div class="selo-destaque"><img src="img/icons/12.png" alt="Destaque" class="icone-pp"> Destaque</div>';
  }

  return `
    <div class="card-livro ${classeDestaque}"
         style="--card-fundo:${tema.fundo};--card-realce:${tema.realce};--card-texto:${cores.texto};--card-subtitulo:${cores.subtexto}"
         data-id="${livro.id}"
         onclick="abrirModalLivro(${livro.id})">
      ${badgeDestaque}
      <div class="livro-capa" style="background:linear-gradient(135deg,${tema.realce}22 0%,${tema.realce}55 100%)">
        ${capa}
      </div>
      <div class="livro-info">
        <span class="livro-categoria" style="color:${tema.realce}">${livro.categoria}</span>
        <h3 class="livro-titulo">${livro.titulo}</h3>
        <p class="livro-autor">${livro.autor}</p>
        <div class="livro-rodape">
          <span class="livro-preco">${livro.preco}</span>
          <div class="livro-acoes">
            <button class="botao-carrinho-card"
              onclick="event.stopPropagation();aoClicarAdicionarAoCarrinho(${livro.id})">
              + Carrinho
            </button>
            <button class="botao-comprar"
              onclick="event.stopPropagation();aoClicarComprarAgora(${livro.id})">
              Comprar
            </button>
          </div>
        </div>
      </div>
    </div>`;
}

function abrirModalLivro(id) {
  let livro = null;
  for (let i = 0; i < LIVROS.length; i++) {
    if (LIVROS[i].id === id) {
      livro = LIVROS[i];
      break;
    }
  }
  if (!livro) return;

  let extras = livro;
  const tema   = temaDaCategoria(livro.categoria);
  const cores  = coresDeTema(tema);

  aplicarTemaNoModal(tema, cores);
  preencherCapaNoModal(livro, tema);
  preencherInfoNoModal(livro, extras, tema);
  registrarBotoesDoModal(livro, tema);

  document.getElementById('bookModal').classList.add('aberto');
  document.body.style.overflow = 'hidden';
}

function aplicarTemaNoModal(tema, cores) {
  const acoes = document.querySelector('.modal-livro-acoes');
  acoes.innerHTML = `
    <button class="botao-modal-comprar" id="modalBtnComprar">Comprar Agora</button>
    <button class="botao-modal-carrinho" id="modalBtnCarrinho">+ Carrinho</button>`;

  document.querySelector('.modal-livro-ficha-grade').innerHTML = `
    <div class="ficha-item"><span class="ficha-rotulo">Editora</span><span class="ficha-valor" id="specEditora"></span></div>
    <div class="ficha-item"><span class="ficha-rotulo">Autor</span><span class="ficha-valor" id="specAutor"></span></div>
    <div class="ficha-item"><span class="ficha-rotulo">Publicação</span><span class="ficha-valor" id="specPublicacao"></span></div>
    <div class="ficha-item"><span class="ficha-rotulo">Edição</span><span class="ficha-valor" id="specEdicao"></span></div>
    <div class="ficha-item"><span class="ficha-rotulo">Idioma</span><span class="ficha-valor" id="specIdioma"></span></div>
    <div class="ficha-item"><span class="ficha-rotulo">Número de Páginas</span><span class="ficha-valor" id="specPaginas"></span></div>
    <div class="ficha-item"><span class="ficha-rotulo">Peso</span><span class="ficha-valor" id="specPeso"></span></div>
    <div class="ficha-item"><span class="ficha-rotulo">Idade</span><span class="ficha-valor" id="specIdade"></span></div>`;
}

function preencherCapaNoModal(livro, tema) {
  const capa = document.getElementById('modalCover');
  capa.style.background = `linear-gradient(135deg,${tema.realce}33 0%,${tema.realce}88 100%)`;

  if (livro.imagem) {
    capa.innerHTML = `<img src="img/capas/${livro.imagem}" alt="${livro.titulo}">`;
  } else {
    capa.innerHTML = `
      <div class="titulo-capa" style="color:${tema.realce};font-family:'Playfair Display',serif;font-size:0.85rem;font-weight:700;text-align:center;line-height:1.3;padding:0 0.5rem">
        ${livro.titulo}
      </div>`;
  }
}

function preencherInfoNoModal(livro, extras, tema) {
  const catEl = document.getElementById('modalCat');
  catEl.textContent = livro.categoria;
  catEl.style.color = tema.realce;

  document.getElementById('modalTitulo').textContent  = livro.titulo;
  document.getElementById('modalAutor').textContent   = livro.autor;

  const precoEl = document.getElementById('modalPreco');
  precoEl.textContent  = livro.preco;
  precoEl.style.color  = tema.realce;

  document.getElementById('modalSinopse').textContent   = extras.sinopse    || '';
  document.getElementById('specEditora').textContent    = extras.editora    || '';
  document.getElementById('specAutor').textContent      = livro.autor       || '';
  document.getElementById('specPublicacao').textContent = extras.publicacao || '';
  document.getElementById('specEdicao').textContent     = extras.edicao     || '';
  document.getElementById('specIdioma').textContent     = extras.idioma     || '';
  document.getElementById('specPaginas').textContent    = extras.paginas    || '';
  document.getElementById('specPeso').textContent       = extras.peso       || '';
  document.getElementById('specIdade').textContent      = extras.idade      || '';
}

function registrarBotoesDoModal(livro, tema) {
  const btnComprar   = document.getElementById('modalBtnComprar');
  const btnCarrinho  = document.getElementById('modalBtnCarrinho');

  btnComprar.style.background  = tema.realce;
  btnComprar.onclick = function() {
    fecharModalLivro();
    aoClicarComprarAgora(livro.id);
  };

  btnCarrinho.style.borderColor = tema.realce;
  btnCarrinho.style.setProperty('--botao-carrinho-cor', tema.realce);
  btnCarrinho.onclick = function() {
    fecharModalLivro();
    aoClicarAdicionarAoCarrinho(livro.id);
  };
}

function abrirModalCardoAzul() {
  const livroCardoAzul = {
    id:        null,
    titulo:    'Um Cardo-Azul',
    autor:     'Helaine Araújo',
    categoria: 'Romance Fantasia',
    preco:     'R$ 120,00',
    imagem:    '../cardo-azul-fisico.jpg',
  };
  const extras = {
  sinopse: 'Nascida em um mundo marcado pela existência de magos/as e usuários/as de afinidades, Hovy é uma usuária de gelo com um passado sombrio, que busca uma maga poderosa - a lenda conhecida como a Bruxa. Em sua jornada, ela conhece Aaron, um usuário de fogo que se tornou o mais jovem cavaleiro à serviço direto do Imperador, sendo conhecido como o prodígio do Império de Mattiya. Depois de um primeiro encontro nada amistoso, eles se reencontram meses depois e, por coincidência do destino (talvez), passam a viajar juntos, compartilhando o mesmo objetivo. O encontro entre a solidão e a liberdade de Hovy com o espírito cativo de Aaron, prisioneiro das próprias responsabilidades, explode e os transforma. O convívio diário poderá libertá-los das próprias amarras?',
  edicao:    '1ª edição',
  idioma:    'Português',
  paginas:   '592 páginas',
  editora:   'Dialética',
  publicacao: '25 agosto de 2026',
  peso:      '845 g',
  idade:     '???',
  };
  const tema = { fundo: '#020d1f', realce: '#00c8ff' };

  aplicarTemaNoModal(tema, coresDeTema(tema));
  preencherCapaNoModal(livroCardoAzul, tema);
  preencherInfoNoModal(livroCardoAzul, extras, tema);

  document.querySelector('.modal-livro-acoes').innerHTML = `
    <button class="botao-banner-primario" id="modalBtnReservar"
      style="background:${tema.realce};color:#020d1f;border:none;padding:0.75rem 1.5rem;border-radius:999px;font-weight:700;cursor:pointer;font-size:1rem;">
      Reservar - R$ 120,00
    </button>`;
  document.getElementById('modalBtnReservar').onclick = function() {
    fecharModalLivro();
    aoClicarComprarAgoraComDados('Um Cardo-Azul (Físico)', 'Helaine Araújo', 'R$ 120,00', 'Romance Fantasia');
  };

  document.getElementById('bookModal').classList.add('aberto');
  document.body.style.overflow = 'hidden';
}

function fecharModalLivro() {
  document.getElementById('bookModal').classList.remove('aberto');
  document.body.style.overflow = '';
}

document.getElementById('bookModal').addEventListener('click', function(e) {
  if (e.target === this) fecharModalLivro();
});

document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    fecharModalLivro();
    fecharCarrinho();
  }
});

function salvarIntencao(tipo, titulo, autor, preco, categoria, id) {
  sessionStorage.setItem('intencao', JSON.stringify({ tipo, titulo, autor, preco, categoria, id: id || null }));
}

function aoClicarComprarAgora(id) {
  let livro = null;
  for (let i = 0; i < LIVROS.length; i++) {
    if (LIVROS[i].id === id) {
      livro = LIVROS[i];
      break;
    }
  }
  if (livro) {
    aoClicarComprarAgoraComDados(livro.titulo, livro.autor, livro.preco, livro.categoria, livro.id);
  }
}

function aoClicarComprarAgoraComDados(titulo, autor, preco, categoria, id) {
  if (USUARIO_LOGADO) {
    adicionarAoCarrinhoSilencioso(titulo, autor, preco, categoria, id);
    window.location.href = 'confirmar-compra.php';
  } else {
    salvarIntencao('comprar', titulo, autor, preco, categoria, id);
    window.location.href = 'login.php?proximo=vitrine';
  }
}

function aoClicarAdicionarAoCarrinho(id) {
  let livro = null;
  for (let i = 0; i < LIVROS.length; i++) {
    if (LIVROS[i].id === id) {
      livro = LIVROS[i];
      break;
    }
  }
  if (!livro) return;

  if (USUARIO_LOGADO) {
    adicionarAoCarrinho(livro.titulo, livro.autor, livro.preco, livro.categoria, livro.id);
  } else {
    salvarIntencao('carrinho', livro.titulo, livro.autor, livro.preco, livro.categoria, livro.id);
    window.location.href = 'login.php?proximo=vitrine';
  }
}

function executarIntencaoPendente() {
  const raw = sessionStorage.getItem('intencao');
  if (!raw) return;

  let intencao;
  try { intencao = JSON.parse(raw); } catch (e) { return; }
  sessionStorage.removeItem('intencao');

  if (!intencao || !intencao.titulo) return;

  let jaNoCarrinho = null;
  for (let i = 0; i < carrinho.length; i++) {
    if (carrinho[i].titulo === intencao.titulo) {
      jaNoCarrinho = carrinho[i];
      break;
    }
  }
  if (!jaNoCarrinho) {
    carrinho.push({ id: intencao.id || null, titulo: intencao.titulo, autor: intencao.autor, preco: intencao.preco, categoria: intencao.categoria, qtd: 1 });
    salvarCarrinho();
    atualizarContadorCarrinho();
  }

  if (intencao.tipo === 'comprar') {
    mostrarToast(`"${intencao.titulo}" adicionado ao carrinho!`);
  } else {
    mostrarToast(`"${intencao.titulo}" adicionado ao carrinho!`);
  }
}

function filtrarCategoria(categoria) {
  filtroAtual = categoria;

  const botoes = document.querySelectorAll('.categoria-botao');
  for (let i = 0; i < botoes.length; i++) {
    botoes[i].classList.remove('ativo');
  }
  event.target.classList.add('ativo');

  let lista = [];
  if (categoria === 'all') {
    lista = LIVROS;
  } else {
    for (let i = 0; i < LIVROS.length; i++) {
      if (LIVROS[i].categoria === categoria) {
        lista.push(LIVROS[i]);
      }
    }
  }
  const titulo = document.getElementById('catalogTitle');
  if (categoria === 'all') {
    titulo.textContent = 'Todo o Catálogo';
  } else {
    titulo.textContent = categoria;
  }
  renderizarLivros(lista);
}

function buscarLivros() {
  const termo = document.getElementById('searchInput').value.toLowerCase().trim();
  if (!termo) { renderizarLivros(LIVROS); return; }

  const resultado = [];
  for (let i = 0; i < LIVROS.length; i++) {
    const livro = LIVROS[i];
    if (livro.titulo.toLowerCase().includes(termo) ||
        livro.autor.toLowerCase().includes(termo) ||
        livro.categoria.toLowerCase().includes(termo)) {
      resultado.push(livro);
    }
  }
  document.getElementById('catalogTitle').textContent = `Resultados para "${termo}"`;
  renderizarLivros(resultado);
}

document.getElementById('searchInput').addEventListener('keydown', function(e) {
  if (e.key === 'Enter') buscarLivros();
});

function precoParaFloat(preco) {
  return parseFloat(preco.replace('R$ ', '').replace(',', '.'));
}

function adicionarAoCarrinhoSilencioso(titulo, autor, preco, categoria, id) {
  let itemExistente = null;
  for (let i = 0; i < carrinho.length; i++) {
    if (carrinho[i].titulo === titulo) {
      itemExistente = carrinho[i];
      break;
    }
  }
  if (itemExistente) {
    itemExistente.qtd++;
  } else {
    carrinho.push({ id: id || null, titulo, autor, preco, categoria, qtd: 1 });
  }
  salvarCarrinho();
  atualizarContadorCarrinho();
}

function adicionarAoCarrinho(titulo, autor, preco, categoria, id) {
  adicionarAoCarrinhoSilencioso(titulo, autor, preco, categoria, id);
  mostrarToast(`"${titulo}" adicionado ao carrinho!`);
}

function salvarCarrinho() {
  sessionStorage.setItem('carrinho_labirinto', JSON.stringify(carrinho));
}

function atualizarContadorCarrinho() {
  let total = 0;
  for (let i = 0; i < carrinho.length; i++) {
    total = total + carrinho[i].qtd;
  }
  document.getElementById('cartCount').textContent = total;
}

function abrirCarrinho() {
  document.getElementById('cartModal').classList.add('aberto');
  renderizarCarrinho();
}

function fecharCarrinho() {
  document.getElementById('cartModal').classList.remove('aberto');
}

document.getElementById('cartBtn').addEventListener('click', abrirCarrinho);

function renderizarCarrinho() {
  const container = document.getElementById('cartItems');

  if (carrinho.length === 0) {
    container.innerHTML = '<p class="carrinho-vazio">Seu carrinho está vazio.</p>';
    document.getElementById('cartTotal').textContent = 'R$ 0,00';
    return;
  }

  let total = 0;
  let html = '';

  for (let indice = 0; indice < carrinho.length; indice++) {
    const item = carrinho[indice];
    const valor = precoParaFloat(item.preco);
    total += valor * item.qtd;

    html += `
      <div class="item-carrinho">
        <div class="item-carrinho-info">
          <strong>${item.titulo}</strong>
          <small>${item.autor}</small>
        </div>
        <div class="item-carrinho-controles">
          <button onclick="alterarQuantidade(${indice}, -1)"><img src="img/icons/15.png" alt="Menos" class="icone-pp"></button>
          <span>${item.qtd}</span>
          <button onclick="alterarQuantidade(${indice}, 1)"><img src="img/icons/14.png" alt="Mais" class="icone-pp"></button>
        </div>
        <div class="item-carrinho-preco">${item.preco}</div>
        <button class="carrinho-remover" onclick="removerItem(${indice})">
          <img src="img/icons/13.png" alt="Remover" class="icone-pp">
        </button>
      </div>`;
  }

  container.innerHTML = html;

  document.getElementById('cartTotal').textContent = `R$ ${total.toFixed(2).replace('.', ',')}`;
}

function alterarQuantidade(indice, delta) {
  carrinho[indice].qtd += delta;
  if (carrinho[indice].qtd <= 0) carrinho.splice(indice, 1);
  salvarCarrinho();
  atualizarContadorCarrinho();
  renderizarCarrinho();
}

function removerItem(indice) {
  carrinho.splice(indice, 1);
  salvarCarrinho();
  atualizarContadorCarrinho();
  renderizarCarrinho();
}

function finalizarCompra() {
  if (carrinho.length === 0) { mostrarToast('Adicione livros antes de finalizar!'); return; }
  salvarCarrinho();
  if (USUARIO_LOGADO) {
    window.location.href = 'confirmar-compra.php';
  } else {
    window.location.href = 'login.php?proximo=vitrine';
  }
}

function rolarPara(id) {
  document.getElementById(id).scrollIntoView({ behavior: 'smooth' });
}

function mostrarToast(mensagem) {
  const toast = document.createElement('div');
  toast.className  = 'aviso';
  toast.textContent = mensagem;
  document.body.appendChild(toast);
  setTimeout(function() {
    toast.classList.add('visivel');
  }, 10);
  setTimeout(function() {
    toast.classList.remove('visivel');
    setTimeout(function() {
      toast.remove();
    }, 300);
  }, 2500);
}

carregarLivrosDoServidor();

/* Viyctor & Yasmim */