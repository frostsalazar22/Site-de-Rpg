// abas.js
export function initAbas() {
  // 🔹 Lista fixa das abas disponíveis
  const abasValidas = ["chat", "sheets", "music", "maps", "config"];

  // 🔹 Pega botões e telas pelo atributo data-tab
  const botoes = {};
  const telas = {};

  abasValidas.forEach((aba) => {
    botoes[aba] = document.querySelector(`.abas .aba[data-tab="${aba}"]`);
    telas[aba] = document.querySelector(`.conteudo-aba[data-tab="${aba}"]`);
  });

  function ativarAba(alvo) {
    if (!abasValidas.includes(alvo)) return;

    // 🔹 Remove estado ativo de tudo
    abasValidas.forEach((aba) => {
      if (botoes[aba]) botoes[aba].classList.remove("ativa");
      if (telas[aba]) telas[aba].classList.remove("ativo");
    });

    // 🔹 Ativa apenas o botão + tela da aba escolhida
    if (botoes[alvo]) botoes[alvo].classList.add("ativa");
    if (telas[alvo]) telas[alvo].classList.add("ativo");

    // 🔹 Ajuste especial pro chat: rolar mensagens para o fim
    if (alvo === "chat") {
      const mensagens = telas.chat?.querySelector(".mensagens");
      if (mensagens) mensagens.scrollTop = mensagens.scrollHeight;
    }
  }

  // 🔹 Liga evento de clique em cada botão
  abasValidas.forEach((aba) => {
    if (botoes[aba]) {
      botoes[aba].addEventListener("click", () => ativarAba(aba));
    }
  });

  // 🔹 Abre com chat ativo por padrão
  ativarAba("chat");
}
