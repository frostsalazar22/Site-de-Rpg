// Aba de Músicas - Functionality
document.addEventListener('DOMContentLoaded', () => {
    const mainPlayBtn = document.querySelector('.ctrl-btn.play');
    const musicTitle = document.querySelector('.music-title');
    const musicArtist = document.querySelector('.music-artist');
    const coverImg = document.querySelector('.cover');
    const musicLibrary = document.getElementById('music-library');
    const importBtn = document.getElementById('music-import-btn');
    const importInput = document.getElementById('music-import-file');
    const audio = document.getElementById('music-audio');
    const progressContainer = document.querySelector('.music-progress');
    const progressFill = document.querySelector('.music-progress__fill');
    const progressInput = document.querySelector('.music-progress__input');
    const currentTimeLabel = document.querySelector('.music-progress__current');
    const durationLabel = document.querySelector('.music-progress__duration');

    const storageKey = 'music-library';
    const currentKey = 'current-music-id';
    const dbName = 'rpg-music-db';
    const dbStore = 'tracks';
    const defaultCover = coverImg ? coverImg.src : '';

    let library = [];
    let currentTrackId = null;
    let isPlaying = false;
    let currentObjectUrl = '';

    if (!mainPlayBtn || !musicTitle || !musicArtist || !musicLibrary || !audio) {
        console.warn('Elementos da aba de música não encontrados');
        return;
    }

    library = loadLibrary();

    renderLibrary();
    void restoreCurrentTrack();

    importBtn?.addEventListener('click', () => {
        if (importInput) importInput.click();
    });

    importInput?.addEventListener('change', async (e) => {
        const file = e.target.files && e.target.files[0];
        if (!file) return;

        if (!file.type.startsWith('audio/')) {
            alert('Arquivo invalido. Selecione um arquivo de audio.');
            importInput.value = '';
            return;
        }

        if (file.size > 10 * 1024 * 1024) {
            alert('Arquivo muito grande. Tente um audio de ate 10MB.');
            importInput.value = '';
            return;
        }

        const defaultTitle = file.name.replace(/\.[^/.]+$/, '');
        const title = prompt('Nome da musica', defaultTitle) || defaultTitle;
        const artist = prompt('Artista', 'Desconhecido') || 'Desconhecido';

        const id = String(Date.now());
        const track = {
            id,
            title,
            artist,
            cover: defaultCover,
            src: '',
            blobId: id
        };

        try {
            await saveTrackBlob(id, file);
        } catch (error) {
            alert('Nao foi possivel salvar o audio no navegador.');
            importInput.value = '';
            console.warn('Erro ao salvar audio:', error);
            return;
        }

        library.unshift(track);
        if (!saveLibrary()) {
            alert('Nao foi possivel salvar a biblioteca de musicas.');
        }

        renderLibrary();
        await loadTrack(track.id);
        void playMusic();

        importInput.value = '';
    });

    progressInput?.addEventListener('input', () => {
        if (!audio.duration) return;
        const value = Number(progressInput.value) || 0;
        audio.currentTime = value;
        updateProgress();
    });

    musicLibrary.addEventListener('click', async (e) => {
        const target = e.target;
        const li = target.closest('li');
        if (!li || !li.dataset.id) return;
        if (li.classList.contains('music-empty')) return;

        await loadTrack(li.dataset.id);
        void playMusic();
    });

    mainPlayBtn.addEventListener('click', async () => {
        if (!currentTrackId && library.length > 0) {
            await loadTrack(library[0].id);
        }

        if (isPlaying) {
            pauseMusic();
        } else {
            void playMusic();
        }
    });

    const ctrlBtns = document.querySelectorAll('.ctrl-btn');
    if (ctrlBtns.length >= 1) {
        ctrlBtns[0].addEventListener('click', () => void playRelative(-1));
    }
    if (ctrlBtns.length >= 3) {
        ctrlBtns[2].addEventListener('click', () => void playRelative(1));
    }

    audio.addEventListener('ended', () => void playRelative(1));
    audio.addEventListener('timeupdate', updateProgress);
    audio.addEventListener('loadedmetadata', updateProgress);
    audio.addEventListener('play', () => {
        isPlaying = true;
        updatePlayButton();
        updateActiveStyles();
    });
    audio.addEventListener('pause', () => {
        isPlaying = false;
        updatePlayButton();
        updateActiveStyles();
    });

    function loadLibrary() {
        try {
            const raw = localStorage.getItem(storageKey);
            const parsed = raw ? JSON.parse(raw) : [];
            const filtered = Array.isArray(parsed)
                ? parsed.filter(item => item && (item.blobId || item.src))
                : [];
            if (filtered.length !== (parsed?.length || 0)) {
                try {
                    localStorage.setItem(storageKey, JSON.stringify(filtered));
                } catch (error) {
                    console.warn('Erro ao limpar biblioteca de musicas:', error);
                }
            }
            return filtered;
        } catch (e) {
            console.warn('Erro ao carregar biblioteca de musicas:', e);
            return [];
        }
    }

    function saveLibrary() {
        try {
            localStorage.setItem(storageKey, JSON.stringify(library));
            return true;
        } catch (error) {
            console.warn('Erro ao salvar biblioteca de musicas:', error);
            return false;
        }
    }

    function renderLibrary() {
        musicLibrary.innerHTML = '';

        if (library.length === 0) {
            const empty = document.createElement('li');
            empty.className = 'music-empty';
            empty.textContent = 'Importe as musicas para aparecer aqui.';
            musicLibrary.appendChild(empty);
            return;
        }

        library.forEach((track) => {
            const li = document.createElement('li');
            li.dataset.id = track.id;

            const span = document.createElement('span');
            const strong = document.createElement('strong');
            const p = document.createElement('p');
            strong.textContent = track.title;
            p.textContent = track.artist;
            span.appendChild(strong);
            span.appendChild(p);

            const btn = document.createElement('button');
            btn.className = 'play-icon';
            btn.type = 'button';
            btn.title = 'Reproduzir';
            btn.setAttribute('aria-label', 'Reproduzir');
            btn.textContent = track.id === currentTrackId && isPlaying ? '⏸' : '▶';

            li.appendChild(span);
            li.appendChild(btn);
            musicLibrary.appendChild(li);
        });

        updateActiveStyles();
    }

    async function restoreCurrentTrack() {
        const savedId = localStorage.getItem(currentKey);
        if (savedId) {
            await loadTrack(savedId);
        } else if (library.length > 0) {
            await loadTrack(library[0].id);
        }
    }

    async function loadTrack(id) {
        const track = library.find(item => item.id === id);
        if (!track) return;

        currentTrackId = track.id;
        musicTitle.textContent = track.title;
        musicArtist.textContent = track.artist;
        if (coverImg) coverImg.src = track.cover || defaultCover;

        const src = await resolveTrackSource(track);
        if (src) {
            audio.src = src;
        } else {
            audio.removeAttribute('src');
        }

        localStorage.setItem(currentKey, track.id);
        updateProgress(true);
        updateActiveStyles();
    }

    async function playMusic() {
        if (!currentTrackId) return;
        const track = library.find(item => item.id === currentTrackId);
        if (!track) return;

        if (!audio.src) {
            const src = await resolveTrackSource(track);
            if (src) audio.src = src;
        }

        if (!audio.src) {
            alert('Importe a musica antes de reproduzir.');
            return;
        }

        isPlaying = true;
        updatePlayButton();
        addPulseAnimation();
        audio.play().catch(() => {
            pauseMusic();
        });
    }

    function pauseMusic() {
        isPlaying = false;
        updatePlayButton();
        removePulseAnimation();
        audio.pause();
    }

    async function playRelative(step) {
        if (!library.length) return;
        const index = library.findIndex(item => item.id === currentTrackId);
        const nextIndex = index >= 0 ? (index + step + library.length) % library.length : 0;
        await loadTrack(library[nextIndex].id);
        void playMusic();
    }

    function updateActiveStyles() {
        const items = musicLibrary.querySelectorAll('li');
        items.forEach((li) => {
            if (li.classList.contains('music-empty')) return;
            if (li.dataset.id === currentTrackId) {
                li.style.background = 'rgba(56,189,248,0.2)';
                li.style.borderColor = '#38bdf8';
                const icon = li.querySelector('.play-icon');
                if (icon) icon.textContent = isPlaying ? '⏸' : '▶';
            } else {
                li.style.background = 'rgba(30,41,59,0.6)';
                li.style.borderColor = 'rgba(56,189,248,0.2)';
                const icon = li.querySelector('.play-icon');
                if (icon) icon.textContent = '▶';
            }
        });
    }

    function updatePlayButton() {
        if (isPlaying) {
            mainPlayBtn.classList.add('playing');
            mainPlayBtn.textContent = '⏸';
        } else {
            mainPlayBtn.classList.remove('playing');
            mainPlayBtn.textContent = '▶';
        }
    }

    function updateProgress(forceReset = false) {
        if (!progressInput || !progressFill || !currentTimeLabel || !durationLabel) return;

        const duration = Number.isFinite(audio.duration) ? audio.duration : 0;
        const current = Number.isFinite(audio.currentTime) ? audio.currentTime : 0;

        if (forceReset || !duration) {
            progressInput.max = duration ? String(duration) : '0';
        }

        progressInput.max = duration ? String(duration) : '0';
        progressInput.value = duration ? String(Math.min(current, duration)) : '0';

        const percent = duration ? (current / duration) * 100 : 0;
        progressFill.style.width = `${percent}%`;
        currentTimeLabel.textContent = formatTime(current);
        durationLabel.textContent = formatTime(duration);
    }

    function formatTime(seconds) {
        if (!Number.isFinite(seconds) || seconds < 0) return '0:00';
        const mins = Math.floor(seconds / 60);
        const secs = Math.floor(seconds % 60);
        return `${mins}:${String(secs).padStart(2, '0')}`;
    }

    function addPulseAnimation() {
        if (!document.getElementById('music-pulse-style')) {
            const style = document.createElement('style');
            style.id = 'music-pulse-style';
            style.textContent = `
                @keyframes musicPulse {
                    0%, 100% { box-shadow: 0 0 8px rgba(56,189,248,0.3); }
                    50% { box-shadow: 0 0 16px rgba(56,189,248,0.6); }
                }
                .ctrl-btn.play.playing {
                    animation: musicPulse 1s infinite;
                }
            `;
            document.head.appendChild(style);
        }
    }

    function removePulseAnimation() {
        const style = document.getElementById('music-pulse-style');
        if (style) style.remove();
    }

    async function openDatabase() {
        return new Promise((resolve, reject) => {
            const request = indexedDB.open(dbName, 1);

            request.onupgradeneeded = () => {
                const db = request.result;
                if (!db.objectStoreNames.contains(dbStore)) {
                    db.createObjectStore(dbStore, { keyPath: 'id' });
                }
            };

            request.onsuccess = () => resolve(request.result);
            request.onerror = () => reject(request.error);
        });
    }

    async function saveTrackBlob(id, blob) {
        const db = await openDatabase();
        return new Promise((resolve, reject) => {
            const transaction = db.transaction(dbStore, 'readwrite');
            const store = transaction.objectStore(dbStore);
            const request = store.put({ id, blob });

            request.onsuccess = () => resolve(true);
            request.onerror = () => reject(request.error);
        });
    }

    async function getTrackBlob(id) {
        const db = await openDatabase();
        return new Promise((resolve, reject) => {
            const transaction = db.transaction(dbStore, 'readonly');
            const store = transaction.objectStore(dbStore);
            const request = store.get(id);

            request.onsuccess = () => resolve(request.result ? request.result.blob : null);
            request.onerror = () => reject(request.error);
        });
    }

    async function resolveTrackSource(track) {
        if (track.src) {
            return track.src;
        }

        if (!track.blobId) {
            return '';
        }

        try {
            const blob = await getTrackBlob(track.blobId);
            if (!blob) return '';

            if (currentObjectUrl) {
                URL.revokeObjectURL(currentObjectUrl);
                currentObjectUrl = '';
            }

            currentObjectUrl = URL.createObjectURL(blob);
            return currentObjectUrl;
        } catch (error) {
            console.warn('Erro ao recuperar audio:', error);
            return '';
        }
    }

    updateProgress(true);
    updatePlayButton();
});
