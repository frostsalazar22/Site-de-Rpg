document.addEventListener("DOMContentLoaded", () => {
  // Procurar por radios de imagem_tipo (mesmo padrão usado em todas as entidades)
  const radios = document.querySelectorAll('input[name="imagem_tipo"]');
  
  if (radios.length === 0) {
    console.warn('[imagem-toggle] Nenhum radio encontrado com name="imagem_tipo"');
    return;
  }

  radios.forEach((radio) => {
    // Encontrar o container pai que contém upload e link
    const formRow = radio.closest('.form-row') || radio.closest('.image-selector');
    if (!formRow) {
      console.warn('[imagem-toggle] Não encontrado container para:', radio);
      return;
    }

    const uploadBox = formRow.parentElement?.querySelector("#imagem-upload") || 
                      document.getElementById("imagem-upload");
    const linkBox = formRow.parentElement?.querySelector("#imagem-link") || 
                    document.getElementById("imagem-link");

    if (!uploadBox || !linkBox) {
      console.warn('[imagem-toggle] Elementos upload ou link não encontrados');
      return;
    }

    // Listener para mudança
    radio.addEventListener("change", () => {
      if (radio.value === "arquivo") {
        uploadBox.classList.remove("hidden");
        linkBox.classList.add("hidden");
        console.log('[imagem-toggle] Modo: arquivo');
      } else if (radio.value === "url") {
        linkBox.classList.remove("hidden");
        uploadBox.classList.add("hidden");
        console.log('[imagem-toggle] Modo: url');
      }
    });
  });

  // Inicializar estado correto no carregamento
  const checkedRadio = document.querySelector('input[name="imagem_tipo"]:checked');
  if (checkedRadio) {
    checkedRadio.dispatchEvent(new Event('change', { bubbles: true }));
  }
});
