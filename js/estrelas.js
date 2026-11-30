// Cria estrelas piscando no fundo da area das informações do usuário (perfil).
function criarEstrelas(idCamada, quantidade) {
  const camada = document.getElementById(idCamada);
  if (!camada) return;
  for (let i = 0; i < quantidade; i++) {
    const estrela = document.createElement('div');
    estrela.className = 'estrela';
    estrela.style.cssText =
      'left:' + (Math.random() * 100) + '%;' +
      'top:' + (Math.random() * 100) + '%;' +
      'width:' + (Math.random() * 2 + 1) + 'px;' +
      'height:' + (Math.random() * 2 + 1) + 'px;' +
      'animation-delay:' + (Math.random() * 4) + 's;' +
      'animation-duration:' + (Math.random() * 3 + 2) + 's';
    camada.appendChild(estrela);
  }
}
