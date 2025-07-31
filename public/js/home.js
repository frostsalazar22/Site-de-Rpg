function filtrar() {
  const filtroTipo = document.getElementById('category-select').value.toLowerCase();
  const buscaTexto = document.getElementById('search-input').value.toLowerCase();

  const cards = document.querySelectorAll('.card');

  cards.forEach(card => {
    const tipo = card.getAttribute('data-type');
    const nome = card.getAttribute('data-name').toLowerCase();

    const correspondeTipo = (filtroTipo === 'todos' || tipo === filtroTipo);
    const correspondeBusca = nome.includes(buscaTexto);

    card.style.display = (correspondeTipo && correspondeBusca) ? 'block' : 'none';
  });
}

// Corrigido: mover esta função para fora
function openTab(tabId) {
  // Remove 'active' de todas as abas
  const tabs = document.querySelectorAll('.sidebar-right .tab');
  tabs.forEach(tab => {
    tab.classList.remove('active');
    tab.style.display = 'none';
  });

  // Adiciona 'active' e mostra a aba correspondente
  const selected = document.getElementById(tabId);
  if (selected) {
    selected.classList.add('active');
    selected.style.display = 'block';
  }

  // Remove 'selected' dos ícones
  const buttons = document.querySelectorAll('.sidebar-icons button');
  buttons.forEach(btn => btn.classList.remove('selected'));

  // Adiciona 'selected' no botão correspondente
  const activeButton = document.querySelector(`.sidebar-icons button[data-tab="${tabId}"]`);
  if (activeButton) activeButton.classList.add('selected');
}


function enviarMensagem() {
  const nickname = document.getElementById('nickname').value;
  const message = document.getElementById('chat-message').value;
  const chatDisplay = document.getElementById('chat-display');

  if (message.trim() === '') return;

  const novaMensagem = document.createElement('p');
  novaMensagem.innerHTML = `<strong>${nickname}:</strong> ${message}`;
  chatDisplay.appendChild(novaMensagem);
  document.getElementById('chat-message').value = '';
  chatDisplay.scrollTop = chatDisplay.scrollHeight;
}


