// Aba de Configurações — Frost RPG System
document.addEventListener("DOMContentLoaded", () => {
  // ========== TABS ==========
  const tabButtons = document.querySelectorAll(".config-tab-btn");
  const sections = document.querySelectorAll(".config-section");

  // Alternar entre seções
  tabButtons.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.target;

      // Remover estado ativo
      tabButtons.forEach(b => b.classList.remove("active"));
      sections.forEach(s => s.classList.remove("active"));

      // Ativar a aba selecionada
      btn.classList.add("active");
      document.getElementById(`config-${target}`).classList.add("active");
    });
  });

  // ========== ACCORDION/DROPDOWNS ==========
  const cardHeaders = document.querySelectorAll(".config-card h3");
  
  cardHeaders.forEach(header => {
    // Adicionar classe 'collapsed' aos cards (primeiro abre por padrão, demais fecham)
    const card = header.closest(".config-card");
    if (header !== cardHeaders[0]) {
      card.classList.add("collapsed");
    }

    // Click para abrir/fechar
    header.addEventListener("click", () => {
      card.classList.toggle("collapsed");
    });
  });

  // ========== BOTÕES DE AÇÃO ==========
  const exportBtn = document.querySelector(".btn-primary");
  const importBtn = document.querySelector(".btn-success");

  if (exportBtn) {
    exportBtn.addEventListener("click", () => {
      alert("Exportação de campanha iniciada! 📥");
    });
  }

  if (importBtn) {
    importBtn.addEventListener("click", () => {
      alert("Importação de campanha iniciada! 📤");
    });
  }

  // ========== EDIT BUTTON ==========
  const editBtn = document.querySelector(".edit-btn");
  if (editBtn) {
    editBtn.addEventListener("click", () => {
      alert("Edição de perfil em desenvolvimento! ✏️");
    });
  }
});

