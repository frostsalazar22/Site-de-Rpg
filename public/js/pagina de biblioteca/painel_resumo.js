document.addEventListener("DOMContentLoaded", () => {
  const alertList = document.querySelector(".alert-list");
  if (!alertList) return;

  // Se houver mais de 5 alertas, marca como has-scroll para pequenos ajustes visuais
  const alerts = alertList.querySelectorAll(".alert-card");
  if (alerts.length > 5) {
    alertList.classList.add("has-scroll");
  }

  // Expose a small API on window to allow dynamic updates from other modules
  window.resumoPanel = {
    updateStat(key, value) {
      const el = document.querySelector(`.stat-value[data-key="${key}"]`);
      if (!el) return;
      el.textContent = value;
    },
    addAlert(html) {
      const wrapper = document.createElement("div");
      wrapper.innerHTML = html;
      const node = wrapper.firstElementChild;
      if (node) {
        alertList.appendChild(node);
        if (alertList.querySelectorAll(".alert-card").length > 5) {
          alertList.classList.add("has-scroll");
        }
      }
    },
    clearAlerts() {
      alertList.innerHTML = "";
      alertList.classList.remove("has-scroll");
    }
  };
});
