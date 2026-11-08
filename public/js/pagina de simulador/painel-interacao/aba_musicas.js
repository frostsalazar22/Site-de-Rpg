/* =========================================================
   ABA DE MÚSICAS — Arena RPG
   - Novo layout: seleções, player, volume, biblioteca.
   - Áudios são persistidos em IndexedDB.
   - Metadados/seleções ficam no localStorage.
   - Migra automaticamente a biblioteca da versão anterior.
   ========================================================= */
(function () {
  "use strict";

  const STORAGE_KEY = "arena_music_playlists_v2";
  const CURRENT_PLAYLIST_KEY = "arena_music_current_playlist_v2";
  const CURRENT_TRACK_KEY = "arena_music_current_track_v2";
  const VOLUME_KEY = "arena_music_volume_v2";
  const LEGACY_LIBRARY_KEY = "music-library";

  const DB_NAME = "rpg-music-db";
  const DB_STORE = "tracks";

  const DEFAULT_PLAYLISTS = {
    acao: { name: "⚔️ Ação", tracks: [] },
    suspense: { name: "🌑 Suspense", tracks: [] },
    exploracao: { name: "🗺️ Exploração", tracks: [] },
    combate: { name: "🔥 Combate", tracks: [] },
    descanso: { name: "🏕️ Descanso", tracks: [] },
    taverna: { name: "🍺 Taverna", tracks: [] },
    boss: { name: "👹 Boss", tracks: [] },
  };

  function cloneDefaultPlaylists() {
    return Object.fromEntries(
      Object.entries(DEFAULT_PLAYLISTS).map(([id, playlist]) => [
        id,
        { name: playlist.name, tracks: [] },
      ])
    );
  }

  function createId(prefix) {
    if (window.crypto?.randomUUID) return `${prefix}_${window.crypto.randomUUID()}`;
    return `${prefix}_${Date.now()}_${Math.random().toString(36).slice(2, 10)}`;
  }

  function normalizeTrack(track) {
    if (!track || typeof track !== "object") return null;
    if (!track.id) track.id = createId("track");

    return {
      id: String(track.id),
      title: String(track.title || "Faixa sem nome"),
      artist: String(track.artist || "Arquivo local"),
      duration: typeof track.duration === "number" ? track.duration : track.duration || null,
      blobId: track.blobId ? String(track.blobId) : null,
      src: track.src ? String(track.src) : null,
    };
  }

  function loadPlaylists() {
    try {
      const saved = localStorage.getItem(STORAGE_KEY);
      if (saved) {
        const parsed = JSON.parse(saved);
        if (parsed && typeof parsed === "object" && !Array.isArray(parsed)) {
          const normalized = {};
          Object.entries(parsed).forEach(([id, playlist]) => {
            if (!playlist || typeof playlist !== "object") return;
            normalized[id] = {
              name: String(playlist.name || "Seleção"),
              tracks: Array.isArray(playlist.tracks)
                ? playlist.tracks.map(normalizeTrack).filter(Boolean)
                : [],
            };
          });
          if (Object.keys(normalized).length) return normalized;
        }
      }
    } catch (error) {
      console.warn("Não foi possível carregar as seleções de música:", error);
    }

    const playlists = cloneDefaultPlaylists();

    // Migração da aba de música antiga: mantém arquivos já importados.
    try {
      const legacyRaw = localStorage.getItem(LEGACY_LIBRARY_KEY);
      const legacy = legacyRaw ? JSON.parse(legacyRaw) : [];
      if (Array.isArray(legacy) && legacy.length) {
        playlists.acao.tracks = legacy.map(normalizeTrack).filter(Boolean);
      }
    } catch (error) {
      console.warn("Não foi possível migrar a biblioteca antiga:", error);
    }

    return playlists;
  }

  function initializeMusicPanel() {
    const root = document.getElementById("music-player-app");
    if (!root || root.dataset.musicInitialized === "true") return false;
    root.dataset.musicInitialized = "true";

    const els = {
      audio: document.getElementById("music-audio"),
      playlistSelect: document.getElementById("music-playlist-select"),
      btnNewPlaylist: document.getElementById("music-btn-new-playlist"),
      btnDelPlaylist: document.getElementById("music-btn-del-playlist"),
      albumArt: document.getElementById("music-album-art"),
      playingIndicator: document.getElementById("music-playing-indicator"),
      title: document.getElementById("music-track-title"),
      artist: document.getElementById("music-track-artist"),
      currentTime: document.getElementById("music-current-time"),
      duration: document.getElementById("music-duration"),
      progressContainer: document.getElementById("music-progress-container"),
      progressBar: document.getElementById("music-progress-bar"),
      btnPlay: document.getElementById("music-btn-play"),
      btnPrev: document.getElementById("music-btn-prev"),
      btnNext: document.getElementById("music-btn-next"),
      volumeIcon: document.getElementById("music-volume-icon"),
      volumeSlider: document.getElementById("music-volume-slider"),
      btnImport: document.getElementById("music-btn-import"),
      fileInput: document.getElementById("music-file-input"),
      library: document.getElementById("music-library"),
      playlistCount: document.getElementById("music-playlist-count"),
      modalOverlay: document.getElementById("music-modal-overlay"),
      newPlaylistName: document.getElementById("music-new-playlist-name"),
      btnCancelModal: document.getElementById("music-btn-cancel-modal"),
      btnConfirmModal: document.getElementById("music-btn-confirm-modal"),
    };

    const required = [
      "audio",
      "playlistSelect",
      "title",
      "artist",
      "progressContainer",
      "progressBar",
      "btnPlay",
      "library",
    ];

    if (required.some((key) => !els[key])) {
      console.warn("A aba de música foi carregada sem todos os elementos necessários.");
      return false;
    }

    let playlists = loadPlaylists();
    let currentPlaylistId = localStorage.getItem(CURRENT_PLAYLIST_KEY) || "acao";
    let currentTrackId = null;
    let currentObjectUrl = "";
    let isPlaying = false;

    if (!playlists[currentPlaylistId]) {
      currentPlaylistId = Object.keys(playlists)[0] || "acao";
    }

    const savedVolume = Number.parseFloat(localStorage.getItem(VOLUME_KEY));
    const initialVolume = Number.isFinite(savedVolume) ? clamp(savedVolume, 0, 1) : 0.8;
    els.audio.volume = initialVolume;
    if (els.volumeSlider) els.volumeSlider.value = String(initialVolume);
    updateVolumeIcon(initialVolume);

    savePlaylists();
    populatePlaylistSelect();
    renderLibrary();
    resetCurrentTrackView();

    const savedTrackId = localStorage.getItem(CURRENT_TRACK_KEY);
    if (savedTrackId && getCurrentTracks().some((track) => track.id === savedTrackId)) {
      void loadTrack(savedTrackId, { autoplay: false });
    }

    els.playlistSelect.addEventListener("change", (event) => {
      switchPlaylist(event.target.value);
    });

    els.btnNewPlaylist?.addEventListener("click", openCreatePlaylistModal);
    els.btnDelPlaylist?.addEventListener("click", () => void deleteCurrentPlaylist());
    els.btnCancelModal?.addEventListener("click", closeCreatePlaylistModal);
    els.btnConfirmModal?.addEventListener("click", confirmCreatePlaylist);

    els.newPlaylistName?.addEventListener("keydown", (event) => {
      if (event.key === "Enter") confirmCreatePlaylist();
      if (event.key === "Escape") closeCreatePlaylistModal();
    });

    els.modalOverlay?.addEventListener("click", (event) => {
      if (event.target === els.modalOverlay) closeCreatePlaylistModal();
    });

    els.btnImport?.addEventListener("click", () => els.fileInput?.click());
    els.fileInput?.addEventListener("change", (event) => void importFiles(event));

    els.btnPlay.addEventListener("click", () => void togglePlay());
    els.btnPrev?.addEventListener("click", () => void playRelative(-1));
    els.btnNext?.addEventListener("click", () => void playRelative(1));

    els.progressContainer.addEventListener("click", seekFromPointer);
    els.progressContainer.addEventListener("keydown", seekFromKeyboard);

    els.volumeSlider?.addEventListener("input", (event) => {
      const volume = clamp(Number.parseFloat(event.target.value), 0, 1);
      els.audio.volume = volume;
      localStorage.setItem(VOLUME_KEY, String(volume));
      updateVolumeIcon(volume);
    });

    els.audio.addEventListener("loadedmetadata", updateProgress);
    els.audio.addEventListener("durationchange", updateProgress);
    els.audio.addEventListener("timeupdate", updateProgress);
    els.audio.addEventListener("ended", () => void playRelative(1));
    els.audio.addEventListener("play", () => setPlayingState(true));
    els.audio.addEventListener("pause", () => setPlayingState(false));
    els.audio.addEventListener("error", () => {
      if (currentTrackId) {
        console.warn("Não foi possível reproduzir a faixa selecionada.");
      }
      setPlayingState(false);
    });

    window.addEventListener("beforeunload", revokeCurrentObjectUrl, { once: true });

    function getCurrentTracks() {
      return playlists[currentPlaylistId]?.tracks || [];
    }

    function savePlaylists() {
      try {
        localStorage.setItem(STORAGE_KEY, JSON.stringify(playlists));
        localStorage.setItem(CURRENT_PLAYLIST_KEY, currentPlaylistId);
      } catch (error) {
        console.warn("Não foi possível salvar as seleções de música:", error);
      }
    }

    function populatePlaylistSelect() {
      els.playlistSelect.innerHTML = "";

      Object.entries(playlists).forEach(([id, playlist]) => {
        const option = document.createElement("option");
        option.value = id;
        option.textContent = playlist.name;
        els.playlistSelect.appendChild(option);
      });

      els.playlistSelect.value = currentPlaylistId;
    }

    function switchPlaylist(id) {
      if (!playlists[id] || id === currentPlaylistId) return;

      pauseAndReleaseAudio();
      currentPlaylistId = id;
      currentTrackId = null;
      localStorage.removeItem(CURRENT_TRACK_KEY);
      localStorage.setItem(CURRENT_PLAYLIST_KEY, currentPlaylistId);

      els.playlistSelect.value = currentPlaylistId;
      resetCurrentTrackView();
      renderLibrary();
    }

    function openCreatePlaylistModal() {
      if (!els.modalOverlay) return;
      if (els.newPlaylistName) els.newPlaylistName.value = "";
      els.modalOverlay.classList.add("is-open");
      els.modalOverlay.setAttribute("aria-hidden", "false");
      window.setTimeout(() => els.newPlaylistName?.focus(), 30);
    }

    function closeCreatePlaylistModal() {
      if (!els.modalOverlay) return;
      els.modalOverlay.classList.remove("is-open");
      els.modalOverlay.setAttribute("aria-hidden", "true");
    }

    function confirmCreatePlaylist() {
      const name = els.newPlaylistName?.value.trim();
      if (!name) {
        els.newPlaylistName?.focus();
        return;
      }

      const id = createId("playlist");
      playlists[id] = { name, tracks: [] };
      currentPlaylistId = id;
      currentTrackId = null;
      savePlaylists();
      localStorage.removeItem(CURRENT_TRACK_KEY);

      pauseAndReleaseAudio();
      populatePlaylistSelect();
      resetCurrentTrackView();
      renderLibrary();
      closeCreatePlaylistModal();
    }

    async function deleteCurrentPlaylist() {
      const ids = Object.keys(playlists);
      if (ids.length <= 1) {
        window.alert("Você precisa manter pelo menos uma seleção.");
        return;
      }

      const playlist = playlists[currentPlaylistId];
      const confirmed = window.confirm(`Excluir a seleção "${playlist.name}" e todas as faixas dela?`);
      if (!confirmed) return;

      pauseAndReleaseAudio();

      for (const track of playlist.tracks) {
        if (track.blobId) {
          try {
            await deleteTrackBlob(track.blobId);
          } catch (error) {
            console.warn("Não foi possível remover um áudio do banco local:", error);
          }
        }
      }

      delete playlists[currentPlaylistId];
      currentPlaylistId = Object.keys(playlists)[0];
      currentTrackId = null;
      localStorage.removeItem(CURRENT_TRACK_KEY);
      savePlaylists();

      populatePlaylistSelect();
      resetCurrentTrackView();
      renderLibrary();
    }

    async function importFiles(event) {
      const files = Array.from(event.target.files || []).filter((file) => file.type.startsWith("audio/"));
      if (!files.length) {
        event.target.value = "";
        return;
      }

      if (els.btnImport) {
        els.btnImport.disabled = true;
        els.btnImport.dataset.originalText = els.btnImport.innerHTML;
        els.btnImport.textContent = "Importando...";
      }

      try {
        for (const file of files) {
          const blobId = createId("blob");
          const metadata = parseFileName(file.name);
          const duration = await readAudioDuration(file);

          await saveTrackBlob(blobId, file);

          playlists[currentPlaylistId].tracks.push({
            id: createId("track"),
            title: metadata.title,
            artist: metadata.artist,
            duration,
            blobId,
            src: null,
          });
        }

        savePlaylists();
        renderLibrary();
      } catch (error) {
        console.error("Erro ao importar música:", error);
        window.alert("Não foi possível salvar uma das músicas. Verifique o espaço disponível no navegador e tente novamente.");
      } finally {
        if (els.btnImport) {
          els.btnImport.disabled = false;
          els.btnImport.innerHTML = els.btnImport.dataset.originalText || "📤 Importar";
          delete els.btnImport.dataset.originalText;
        }
        event.target.value = "";
      }
    }

    function renderLibrary() {
      const tracks = getCurrentTracks();
      els.library.innerHTML = "";
      els.playlistCount.textContent = `${tracks.length} ${tracks.length === 1 ? "faixa" : "faixas"}`;

      if (!tracks.length) {
        const empty = document.createElement("div");
        empty.className = "music-empty-state";
        empty.textContent = "Importe músicas para esta seleção.";
        els.library.appendChild(empty);
        return;
      }

      tracks.forEach((track, index) => {
        const item = document.createElement("div");
        item.className = `music-track-item${track.id === currentTrackId ? " is-active" : ""}`;
        item.dataset.trackId = track.id;
        item.tabIndex = 0;
        item.setAttribute("role", "button");
        item.setAttribute("aria-label", `${track.title} — ${track.artist}`);

        const num = document.createElement("div");
        num.className = "music-track-num";
        num.textContent = track.id === currentTrackId && isPlaying ? "♪" : String(index + 1);

        const info = document.createElement("div");
        info.className = "music-track-info";

        const title = document.createElement("div");
        title.className = "music-track-item-title";
        title.textContent = track.title;

        const artist = document.createElement("div");
        artist.className = "music-track-item-artist";
        artist.textContent = track.artist;

        info.append(title, artist);

        const duration = document.createElement("div");
        duration.className = "music-track-duration";
        duration.textContent = displayDuration(track.duration);

        const deleteButton = document.createElement("button");
        deleteButton.className = "music-track-delete";
        deleteButton.type = "button";
        deleteButton.title = "Remover faixa";
        deleteButton.setAttribute("aria-label", `Remover ${track.title}`);
        deleteButton.textContent = "✕";

        item.append(num, info, duration, deleteButton);

        item.addEventListener("click", (event) => {
          if (event.target.closest(".music-track-delete")) return;
          void activateLibraryTrack(track.id);
        });

        item.addEventListener("keydown", (event) => {
          if (event.key === "Enter" || event.key === " ") {
            event.preventDefault();
            void activateLibraryTrack(track.id);
          }
        });

        deleteButton.addEventListener("click", (event) => {
          event.stopPropagation();
          void deleteTrack(track.id);
        });

        els.library.appendChild(item);
      });
    }

    async function activateLibraryTrack(trackId) {
      if (trackId === currentTrackId) {
        await togglePlay();
        return;
      }

      await loadTrack(trackId, { autoplay: true });
    }

    async function deleteTrack(trackId) {
      const tracks = getCurrentTracks();
      const index = tracks.findIndex((track) => track.id === trackId);
      if (index < 0) return;

      const [removed] = tracks.splice(index, 1);

      if (removed.blobId) {
        try {
          await deleteTrackBlob(removed.blobId);
        } catch (error) {
          console.warn("Não foi possível apagar o áudio armazenado:", error);
        }
      }

      if (trackId === currentTrackId) {
        pauseAndReleaseAudio();
        currentTrackId = null;
        localStorage.removeItem(CURRENT_TRACK_KEY);
        resetCurrentTrackView();
      }

      savePlaylists();
      renderLibrary();
    }

    async function loadTrack(trackId, options = {}) {
      const track = getCurrentTracks().find((item) => item.id === trackId);
      if (!track) return false;

      const shouldAutoplay = Boolean(options.autoplay);

      pauseAndReleaseAudio();
      currentTrackId = track.id;
      localStorage.setItem(CURRENT_TRACK_KEY, track.id);

      els.title.textContent = track.title;
      els.artist.textContent = track.artist;
      els.currentTime.textContent = "0:00";
      els.duration.textContent = displayDuration(track.duration, "0:00");
      els.progressBar.style.width = "0%";
      setProgressAria(0);

      const source = await resolveTrackSource(track);
      if (!source) {
        renderLibrary();
        return false;
      }

      els.audio.src = source;
      els.audio.load();
      renderLibrary();

      if (shouldAutoplay) {
        try {
          await els.audio.play();
        } catch (error) {
          console.warn("O navegador bloqueou ou não conseguiu iniciar a reprodução:", error);
          setPlayingState(false);
        }
      }

      return true;
    }

    async function togglePlay() {
      const tracks = getCurrentTracks();
      if (!tracks.length) return;

      if (!currentTrackId) {
        const loaded = await loadTrack(tracks[0].id, { autoplay: true });
        if (!loaded) return;
        return;
      }

      if (els.audio.paused) {
        if (!els.audio.src) {
          const loaded = await loadTrack(currentTrackId, { autoplay: true });
          if (!loaded) return;
        } else {
          try {
            await els.audio.play();
          } catch (error) {
            console.warn("Não foi possível iniciar a reprodução:", error);
          }
        }
      } else {
        els.audio.pause();
      }
    }

    async function playRelative(step) {
      const tracks = getCurrentTracks();
      if (!tracks.length) return;

      let index = tracks.findIndex((track) => track.id === currentTrackId);
      if (index < 0) index = step > 0 ? -1 : 0;

      const nextIndex = (index + step + tracks.length) % tracks.length;
      await loadTrack(tracks[nextIndex].id, { autoplay: true });
    }

    function setPlayingState(playing) {
      isPlaying = Boolean(playing);
      els.btnPlay.textContent = isPlaying ? "⏸" : "▶";
      els.btnPlay.setAttribute("aria-label", isPlaying ? "Pausar" : "Reproduzir");
      els.btnPlay.classList.toggle("is-playing", isPlaying);
      els.albumArt?.classList.toggle("is-playing", isPlaying);
      els.playingIndicator?.classList.toggle("is-visible", isPlaying);
      renderLibrary();
    }

    function updateProgress() {
      const duration = Number.isFinite(els.audio.duration) ? els.audio.duration : numericDurationOfCurrentTrack();
      const current = Number.isFinite(els.audio.currentTime) ? els.audio.currentTime : 0;
      const percent = duration > 0 ? clamp((current / duration) * 100, 0, 100) : 0;

      els.progressBar.style.width = `${percent}%`;
      els.currentTime.textContent = formatTime(current);
      els.duration.textContent = duration > 0 ? formatTime(duration) : "0:00";
      setProgressAria(percent);
    }

    function setProgressAria(percent) {
      els.progressContainer.setAttribute("aria-valuenow", String(Math.round(percent)));
    }

    function numericDurationOfCurrentTrack() {
      const track = getCurrentTracks().find((item) => item.id === currentTrackId);
      if (!track) return 0;
      if (typeof track.duration === "number" && Number.isFinite(track.duration)) return track.duration;
      return parseDuration(track.duration);
    }

    function seekFromPointer(event) {
      if (!currentTrackId || !Number.isFinite(els.audio.duration) || els.audio.duration <= 0) return;

      const rect = els.progressContainer.getBoundingClientRect();
      if (!rect.width) return;

      const ratio = clamp((event.clientX - rect.left) / rect.width, 0, 1);
      els.audio.currentTime = ratio * els.audio.duration;
      updateProgress();
    }

    function seekFromKeyboard(event) {
      if (!currentTrackId || !Number.isFinite(els.audio.duration) || els.audio.duration <= 0) return;
      if (!['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;

      event.preventDefault();

      if (event.key === "Home") els.audio.currentTime = 0;
      if (event.key === "End") els.audio.currentTime = els.audio.duration;
      if (event.key === "ArrowLeft") els.audio.currentTime = Math.max(0, els.audio.currentTime - 5);
      if (event.key === "ArrowRight") els.audio.currentTime = Math.min(els.audio.duration, els.audio.currentTime + 5);
      updateProgress();
    }

    function resetCurrentTrackView() {
      setPlayingState(false);
      els.title.textContent = "Nenhuma Música";
      els.artist.textContent = "Selecione uma faixa";
      els.currentTime.textContent = "0:00";
      els.duration.textContent = "0:00";
      els.progressBar.style.width = "0%";
      setProgressAria(0);
    }

    function pauseAndReleaseAudio() {
      try {
        els.audio.pause();
      } catch (error) {
        // Ignorado: o áudio pode ainda não ter fonte.
      }
      els.audio.removeAttribute("src");
      els.audio.load();
      revokeCurrentObjectUrl();
      setPlayingState(false);
    }

    function revokeCurrentObjectUrl() {
      if (!currentObjectUrl) return;
      URL.revokeObjectURL(currentObjectUrl);
      currentObjectUrl = "";
    }

    async function resolveTrackSource(track) {
      if (track.src) return track.src;
      if (!track.blobId) return "";

      try {
        const blob = await getTrackBlob(track.blobId);
        if (!blob) return "";

        revokeCurrentObjectUrl();
        currentObjectUrl = URL.createObjectURL(blob);
        return currentObjectUrl;
      } catch (error) {
        console.warn("Não foi possível recuperar o áudio armazenado:", error);
        return "";
      }
    }

    function updateVolumeIcon(volume) {
      if (!els.volumeIcon) return;
      if (volume <= 0.001) els.volumeIcon.textContent = "🔇";
      else if (volume < 0.5) els.volumeIcon.textContent = "🔉";
      else els.volumeIcon.textContent = "🔊";
    }
  }

  function clamp(value, min, max) {
    return Math.min(max, Math.max(min, Number.isFinite(value) ? value : min));
  }

  function parseFileName(fileName) {
    const raw = String(fileName || "Música").replace(/\.[^/.]+$/, "").trim() || "Música";
    const separator = raw.indexOf(" - ");

    if (separator > 0 && separator < raw.length - 3) {
      return {
        artist: raw.slice(0, separator).trim() || "Arquivo local",
        title: raw.slice(separator + 3).trim() || raw,
      };
    }

    return { title: raw, artist: "Arquivo local" };
  }

  function formatTime(seconds) {
    if (!Number.isFinite(seconds) || seconds < 0) return "0:00";
    const minutes = Math.floor(seconds / 60);
    const secs = Math.floor(seconds % 60);
    return `${minutes}:${String(secs).padStart(2, "0")}`;
  }

  function parseDuration(value) {
    if (typeof value === "number" && Number.isFinite(value)) return value;
    if (typeof value !== "string") return 0;

    const parts = value.split(":").map((part) => Number.parseInt(part, 10));
    if (parts.some((part) => !Number.isFinite(part))) return 0;

    if (parts.length === 2) return parts[0] * 60 + parts[1];
    if (parts.length === 3) return parts[0] * 3600 + parts[1] * 60 + parts[2];
    return 0;
  }

  function displayDuration(value, fallback = "--:--") {
    if (typeof value === "number" && Number.isFinite(value) && value >= 0) return formatTime(value);
    if (typeof value === "string" && value.trim()) return value;
    return fallback;
  }

  function readAudioDuration(file) {
    return new Promise((resolve) => {
      const audio = document.createElement("audio");
      const objectUrl = URL.createObjectURL(file);
      let settled = false;

      const finish = (duration) => {
        if (settled) return;
        settled = true;
        URL.revokeObjectURL(objectUrl);
        audio.removeAttribute("src");
        resolve(Number.isFinite(duration) ? duration : null);
      };

      audio.preload = "metadata";
      audio.addEventListener("loadedmetadata", () => finish(audio.duration), { once: true });
      audio.addEventListener("error", () => finish(null), { once: true });
      window.setTimeout(() => finish(null), 5000);
      audio.src = objectUrl;
    });
  }

  function openDatabase() {
    return new Promise((resolve, reject) => {
      const request = indexedDB.open(DB_NAME, 1);

      request.onupgradeneeded = () => {
        const db = request.result;
        if (!db.objectStoreNames.contains(DB_STORE)) {
          db.createObjectStore(DB_STORE, { keyPath: "id" });
        }
      };

      request.onsuccess = () => resolve(request.result);
      request.onerror = () => reject(request.error);
    });
  }

  async function saveTrackBlob(id, blob) {
    const db = await openDatabase();

    return new Promise((resolve, reject) => {
      const transaction = db.transaction(DB_STORE, "readwrite");
      const store = transaction.objectStore(DB_STORE);
      store.put({ id, blob });

      transaction.oncomplete = () => {
        db.close();
        resolve(true);
      };
      transaction.onerror = () => {
        const error = transaction.error;
        db.close();
        reject(error);
      };
      transaction.onabort = () => {
        const error = transaction.error;
        db.close();
        reject(error);
      };
    });
  }

  async function getTrackBlob(id) {
    const db = await openDatabase();

    return new Promise((resolve, reject) => {
      const transaction = db.transaction(DB_STORE, "readonly");
      const store = transaction.objectStore(DB_STORE);
      const request = store.get(id);

      request.onsuccess = () => {
        const blob = request.result?.blob || null;
        db.close();
        resolve(blob);
      };
      request.onerror = () => {
        const error = request.error;
        db.close();
        reject(error);
      };
    });
  }

  async function deleteTrackBlob(id) {
    const db = await openDatabase();

    return new Promise((resolve, reject) => {
      const transaction = db.transaction(DB_STORE, "readwrite");
      transaction.objectStore(DB_STORE).delete(id);

      transaction.oncomplete = () => {
        db.close();
        resolve(true);
      };
      transaction.onerror = () => {
        const error = transaction.error;
        db.close();
        reject(error);
      };
      transaction.onabort = () => {
        const error = transaction.error;
        db.close();
        reject(error);
      };
    });
  }

  function bootMusicPanel() {
    if (initializeMusicPanel()) return;

    // Os fragmentos da Arena são carregados de forma assíncrona pelo main.js.
    // O observer inicializa a música assim que o fragmento entrar no DOM.
    const observer = new MutationObserver(() => {
      if (initializeMusicPanel()) observer.disconnect();
    });

    observer.observe(document.documentElement, { childList: true, subtree: true });
    window.setTimeout(() => observer.disconnect(), 15000);
  }

  window.initializeArenaMusicPanel = initializeMusicPanel;

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", bootMusicPanel, { once: true });
  } else {
    bootMusicPanel();
  }
})();
