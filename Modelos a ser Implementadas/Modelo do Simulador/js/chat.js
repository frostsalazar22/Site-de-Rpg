// chat.js
export function initChat() {
  const mensagens = document.querySelector('.conteudo-aba[data-tab="chat"] .mensagens');
  const input = document.querySelector('.input-area input');
  const enviarBtn = document.querySelector('.input-area .enviar');
  const selectFicha = document.querySelector('#ficha-enviar');
  const enviarFichaBtn = document.querySelector('.ficha-selecao .enviar-ficha');

  function scrollToBottom() {
    if (mensagens) mensagens.scrollTop = mensagens.scrollHeight;
  }

  function criarMensagem(usuario, conteudo, tipo = 'jogador') {
    const novaMsg = document.createElement('div');
    novaMsg.classList.add('msg', tipo);
    novaMsg.innerHTML = `
      <div class="msg-header">
        <span class="user">${usuario}</span>
        <span class="hora">${new Date().toLocaleTimeString([], {
          hour: '2-digit',
          minute: '2-digit',
        })}</span>
      </div>
      <p>${conteudo}</p>
    `;
    mensagens.appendChild(novaMsg);
    scrollToBottom();
  }

  function enviarMensagem() {
    const texto = input.value.trim();
    if (!texto) return;
    criarMensagem('Você', texto, 'jogador');
    input.value = '';
  }

  if (enviarBtn) enviarBtn.addEventListener('click', enviarMensagem);
  if (input) {
    input.addEventListener('keypress', (e) => {
      if (e.key === 'Enter') enviarMensagem();
    });
  }

  function enviarFicha() {
    const fichaSelecionada = selectFicha.value;
    if (!fichaSelecionada) return;

    const nomeFicha = selectFicha.options[selectFicha.selectedIndex].text;
    criarMensagem('Sistema', `📄 Ficha <strong>${nomeFicha}</strong> enviada.`, 'sistema');
    selectFicha.selectedIndex = 0;
  }

  if (enviarFichaBtn) enviarFichaBtn.addEventListener('click', enviarFicha);
}
