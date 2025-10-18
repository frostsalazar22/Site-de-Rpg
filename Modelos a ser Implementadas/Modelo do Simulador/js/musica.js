// musica.js
export default function initMusicPlayer() {
  document.addEventListener("DOMContentLoaded", () => {
    // Botão e caixa de volume
    const volumeBtn = document.getElementById("volume-btn");
    const volumeControl = volumeBtn?.parentElement;
    const volumeSlider = document.getElementById("volume-slider");

    if (volumeBtn && volumeControl && volumeSlider) {
      // Toggle da caixa de volume
      volumeBtn.addEventListener("click", () => {
        volumeControl.classList.toggle("active");
      });

      // Controle do volume (placeholder)
      volumeSlider.addEventListener("input", (e) => {
        const volume = e.target.value / 100;
        console.log("Volume atual:", volume);

        // 🔹 Aqui você conecta com o <audio> quando implementar
        // Exemplo:
        // const audio = document.getElementById("audio-player");
        // if (audio) audio.volume = volume;
      });
    }

    // Exemplo futuro: conectar botões de play, pause etc.
    const playBtn = document.getElementById("play");
    if (playBtn) {
      playBtn.addEventListener("click", () => {
        console.log("Play/Pause clicado!");
        // 🔹 Exemplo:
        // if (audio.paused) { audio.play(); } else { audio.pause(); }
      });
    }
  });
}
