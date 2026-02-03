document.addEventListener("DOMContentLoaded", () => {
  // Procurar por todos os containers de imagem (image-selector)
  const imageSelectors = document.querySelectorAll('.image-selector');
  
  if (imageSelectors.length === 0) {
    console.warn('[imagem-toggle] Nenhum seletor de imagem encontrado');
    return;
  }

  imageSelectors.forEach((selector) => {
    // Encontrar os radios dentro deste selector
    const radios = selector.querySelectorAll('input[name="imagem_tipo"]');
    
    if (radios.length === 0) {
      console.warn('[imagem-toggle] Nenhum radio encontrado neste selector');
      return;
    }

    // Encontrar o container pai (geralmente <aside class="panel panel-form">)
    const formContainer = selector.closest('form') || selector.closest('.panel') || selector.parentElement;
    
    if (!formContainer) {
      console.warn('[imagem-toggle] Container do formulário não encontrado');
      return;
    }

    // Encontrar os boxes de upload e link (próximos ao image-selector)
    const uploadBox = formContainer.querySelector("#imagem-upload");
    const linkBox = formContainer.querySelector("#imagem-link");

    if (!uploadBox || !linkBox) {
      console.warn('[imagem-toggle] Elementos #imagem-upload ou #imagem-link não encontrados');
      console.log('Upload:', uploadBox);
      console.log('Link:', linkBox);
      return;
    }

    // Adicionar listener para cada radio
    radios.forEach((radio) => {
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
    const checkedRadio = selector.querySelector('input[name="imagem_tipo"]:checked');
    if (checkedRadio) {
      checkedRadio.dispatchEvent(new Event('change', { bubbles: true }));
      console.log('[imagem-toggle] Inicializado com:', checkedRadio.value);
    }
  });
});
