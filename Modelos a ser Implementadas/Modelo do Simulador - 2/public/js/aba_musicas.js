// ======================= PLAYER DE MÚSICA RPG =======================

document.addEventListener("DOMContentLoaded", () => {
  const playBtn = document.getElementById('play-btn');
  const pauseBtn = document.getElementById('pause-btn');
  const prevBtn = document.getElementById('prev-btn');
  const nextBtn = document.getElementById('next-btn');
  const cover = document.getElementById('cover');
  const title = document.getElementById('music-title');
  const artist = document.getElementById('music-artist');
  const items = document.querySelectorAll('.music-item');
  const addMusicBtn = document.getElementById('add-music');

  // 🎶 Lista de músicas com novas capas online
  let current = 0;
  const musics = [
    {
      title: "Trilha da Taverna Antiga",
      artist: "Desconhecido",
      cover: "https://i.pinimg.com/736x/34/6b/bf/346bbfec52bd6b3c6949fdb5abec2148.jpg",
      file: "/musicas/trilha-taverna.mp3"
    },
    {
      title: "Batalha nas Montanhas",
      artist: "Ragnar",
      cover: "https://i.pinimg.com/736x/7b/f5/4a/7bf54affb0386e44cea30b2c83cca649.jpg",
      file: "/musicas/batalha-montanhas.mp3"
    },
    {
      title: "Canção dos Espíritos",
      artist: "Lyra Élfica",
      cover: "https://i.pinimg.com/736x/99/47/dc/9947dcbb44dd4c6e9ade123c30929004.jpg",
      file: "/musicas/cancao-espiritos.mp3"
    }
  ];

  // 🎧 Elemento de áudio
  const audio = new Audio(musics[current].file);
  let isPlaying = false;

  // 🔄 Atualiza o player
  function loadMusic(index) {
    const m = musics[index];
    cover.src = m.cover;
    title.innerHTML = `<x-iconpark-music-o class="icon" /> ${m.title}`;
    artist.innerHTML = `<x-iconpark-user-o class="icon" /> Compositor: ${m.artist}`;
    audio.src = m.file;

    document.querySelectorAll('.music-item').forEach((i, idx) => {
      i.classList.toggle('active', idx === index);
    });
  }

  // ▶️ Reproduzir
  playBtn.addEventListener('click', () => {
    audio.play();
    isPlaying = true;
    playBtn.classList.add('hidden');
    pauseBtn.classList.remove('hidden');
  });

  // ⏸️ Pausar
  pauseBtn.addEventListener('click', () => {
    audio.pause();
    isPlaying = false;
    pauseBtn.classList.add('hidden');
    playBtn.classList.remove('hidden');
  });

  // ⏭ Próxima
  nextBtn.addEventListener('click', () => {
    current = (current + 1) % musics.length;
    loadMusic(current);
    if (isPlaying) audio.play();
  });

  // ⏮ Anterior
  prevBtn.addEventListener('click', () => {
    current = (current - 1 + musics.length) % musics.length;
    loadMusic(current);
    if (isPlaying) audio.play();
  });

  // 🎵 Selecionar música da lista
  items.forEach((item, index) => {
    item.addEventListener('click', () => {
      current = index;
      loadMusic(current);
      if (isPlaying) audio.play();
    });
  });

  // ➕ Adicionar música (placeholder)
  addMusicBtn.addEventListener('click', () => {
    alert("Função de adicionar música em breve 🎵");
  });

  // 🔁 Atualiza botão conforme fim da música
  audio.addEventListener('ended', () => {
    current = (current + 1) % musics.length;
    loadMusic(current);
    audio.play();
  });

  // Inicializa
  loadMusic(current);
});
