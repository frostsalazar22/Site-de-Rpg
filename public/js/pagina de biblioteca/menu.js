document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.getElementById("viewDropdownToggle");
  const dropdown = document.querySelector(".view-dropdown");

  if (!toggle || !dropdown) return;

  toggle.addEventListener("click", (e) => {
    e.stopPropagation();
    dropdown.classList.toggle("open");
  });

  // Fecha ao clicar fora
  document.addEventListener("click", () => {
    dropdown.classList.remove("open");
  });
});
