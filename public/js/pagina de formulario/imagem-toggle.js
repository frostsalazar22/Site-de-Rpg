document.addEventListener("DOMContentLoaded", () => {
  const radios = document.querySelectorAll('input[name="tipo_imagem"]');
  const uploadBox = document.getElementById("imagem-upload");
  const linkBox = document.getElementById("imagem-link");

  radios.forEach((radio) => {
    radio.addEventListener("change", () => {
      if (radio.value === "upload") {
        uploadBox.classList.remove("hidden");
        linkBox.classList.add("hidden");
      } else {
        linkBox.classList.remove("hidden");
        uploadBox.classList.add("hidden");
      }
    });
  });
});
