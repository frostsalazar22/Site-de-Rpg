document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.getElementById("viewDropdownToggle");
  const dropdown = document.querySelector(".view-dropdown");

  if (toggle && dropdown) {
    toggle.addEventListener("click", (event) => {
      event.stopPropagation();
      const aberto = dropdown.classList.toggle("open");
      toggle.setAttribute("aria-expanded", String(aberto));
    });

    document.addEventListener("click", () => {
      dropdown.classList.remove("open");
      toggle.setAttribute("aria-expanded", "false");
    });
  }

  /* Filtro e busca das entidades exibidas na biblioteca. */
  const entityFilter = document.getElementById("entityFilter");
  const entitySearch = document.getElementById("entitySearch");
  const cardsContainer = document.getElementById("cards");
  const filterStorageKey = "guiaRpgEntityFilter";

  const normalizeText = (value) => String(value || "")
    .normalize("NFD")
    .replace(/[\u0300-\u036f]/g, "")
    .toLowerCase()
    .trim();

  function getEntityCards() {
    if (!cardsContainer) return [];

    const markedCards = cardsContainer.querySelectorAll(
      ":scope > [data-entity], :scope > [data-type], :scope > [data-category], :scope > .card, :scope > article"
    );

    return markedCards.length
      ? Array.from(markedCards)
      : Array.from(cardsContainer.children);
  }

  function getCardEntity(card) {
    const explicitType = card.dataset.entity || card.dataset.type || card.dataset.category;
    if (explicitType) return normalizeText(explicitType);

    const classType = ["personagem", "equipamento", "magia", "criatura", "habilidade", "cenario"]
      .find((type) => card.classList.contains(type));

    return classType || "";
  }

  function applyEntityFilters() {
    const selectedType = entityFilter ? entityFilter.value : "todos";
    const searchTerm = normalizeText(entitySearch ? entitySearch.value : "");
    const cards = getEntityCards();
    let visibleCount = 0;

    cards.forEach((card) => {
      const cardType = getCardEntity(card);
      const cardText = normalizeText(card.textContent);
      const matchesType = selectedType === "todos" || cardType === selectedType;
      const matchesSearch = !searchTerm || cardText.includes(searchTerm);
      const visible = matchesType && matchesSearch;

      card.hidden = !visible;
      card.classList.toggle("is-filtered-out", !visible);
      if (visible) visibleCount += 1;
    });

    if (entityFilter) localStorage.setItem(filterStorageKey, selectedType);

    window.dispatchEvent(new CustomEvent("entityfilterchange", {
      detail: { type: selectedType, search: searchTerm, visibleCount }
    }));
  }

  if (entityFilter) {
    const savedFilter = localStorage.getItem(filterStorageKey);
    const validOption = Array.from(entityFilter.options).some((option) => option.value === savedFilter);
    if (validOption) entityFilter.value = savedFilter;
    entityFilter.addEventListener("change", applyEntityFilters);
  }

  if (entitySearch) entitySearch.addEventListener("input", applyEntityFilters);

  applyEntityFilters();
});
