document.addEventListener("DOMContentLoaded", () => {
  // Procurar por radios de tipo_imagem (pode estar em múltiplos formulários)
  const radios = document.querySelectorAll('input[name="tipo_imagem"]');
  
  if (radios.length === 0) {
    console.warn('[imagem-toggle] Nenhum radio encontrado com name="tipo_imagem"');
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
      if (radio.value === "upload") {
        uploadBox.classList.remove("hidden");
        linkBox.classList.add("hidden");
        console.log('[imagem-toggle] Modo: upload');
      } else if (radio.value === "link") {
        linkBox.classList.remove("hidden");
        uploadBox.classList.add("hidden");
        console.log('[imagem-toggle] Modo: link');
      }
    });
  });

  // Inicializar estado correto no carregamento
  const checkedRadio = document.querySelector('input[name="tipo_imagem"]:checked');
  if (checkedRadio) {
    checkedRadio.dispatchEvent(new Event('change', { bubbles: true }));
  }
});
