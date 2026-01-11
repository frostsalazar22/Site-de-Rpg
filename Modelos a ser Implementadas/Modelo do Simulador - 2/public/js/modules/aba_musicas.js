// Aba de Músicas - Functionality
document.addEventListener('DOMContentLoaded', () => {
    const musicList = document.querySelectorAll('.music-list li');
    const playButtons = document.querySelectorAll('.play-icon');
    const mainPlayBtn = document.querySelector('.ctrl-btn.play');
    const musicTitle = document.querySelector('.music-title');
    const musicArtist = document.querySelector('.music-artist');
    const coverImg = document.querySelector('.cover');

    let currentTrack = null;
    let isPlaying = false;

    // Verificar se elementos existem
    if (!mainPlayBtn || !musicTitle || !musicArtist || musicList.length === 0) {
        console.warn('Elementos da aba de música não encontrados');
        return;
    }

    // Get saved music preference
    const savedMusic = localStorage.getItem('current-music');
    if (savedMusic) {
        try {
            const musicData = JSON.parse(savedMusic);
            loadMusic(musicData.title, musicData.artist, musicData.cover);
        } catch (e) {
            console.warn('Erro ao carregar música salva:', e);
        }
    }

    // Click handlers for play buttons in list
    playButtons.forEach((btn, index) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            e.stopPropagation();
            const li = btn.closest('li');
            if (!li) return;
            
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (!strong || !p) return;
            
            const title = strong.textContent.trim();
            const artist = p.textContent.trim();

            loadMusic(title, artist, coverImg.src);
            currentTrack = index;
            playMusic();
        });
    });

    // Main play/pause button
    mainPlayBtn.addEventListener('click', () => {
        if (currentTrack === null && musicList.length > 0) {
            const firstTrack = musicList[0];
            const strong = firstTrack.querySelector('strong');
            const p = firstTrack.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                currentTrack = 0;
            }
        }

        if (isPlaying) {
            pauseMusic();
        } else {
            playMusic();
        }
    });

    // Previous button - primeiro .ctrl-btn
    const ctrlBtns = document.querySelectorAll('.ctrl-btn');
    if (ctrlBtns.length >= 1) {
        ctrlBtns[0].addEventListener('click', () => {
            if (currentTrack === null || musicList.length === 0) return;
            currentTrack = (currentTrack - 1 + musicList.length) % musicList.length;
            const li = musicList[currentTrack];
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                playMusic();
            }
        });
    }

    // Next button - terceiro .ctrl-btn
    if (ctrlBtns.length >= 3) {
        ctrlBtns[2].addEventListener('click', () => {
            if (currentTrack === null || musicList.length === 0) return;
            currentTrack = (currentTrack + 1) % musicList.length;
            const li = musicList[currentTrack];
            const strong = li.querySelector('strong');
            const p = li.querySelector('p');
            if (strong && p) {
                const title = strong.textContent.trim();
                const artist = p.textContent.trim();
                loadMusic(title, artist, coverImg.src);
                playMusic();
            }
        });
    }

    function loadMusic(title, artist, cover) {
        musicTitle.textContent = title;
        musicArtist.textContent = artist;
        
        // Save to localStorage
        localStorage.setItem('current-music', JSON.stringify({
            title: title,
            artist: artist,
            cover: cover
        }));

        // Update active state in list
        musicList.forEach((li) => {
            const strong = li.querySelector('strong');
            if (strong && strong.textContent.trim() === title) {
                li.style.background = 'rgba(56,189,248,0.2)';
                li.style.borderColor = '#38bdf8';
            } else {
                li.style.background = 'rgba(30,41,59,0.6)';
                li.style.borderColor = 'rgba(56,189,248,0.2)';
            }
        });
    }

    function playMusic() {
        isPlaying = true;
        mainPlayBtn.classList.add('playing');
        mainPlayBtn.innerHTML = '<i class="fa-solid fa-pause"></i>';
        addPulseAnimation();
    }

    function pauseMusic() {
        isPlaying = false;
        mainPlayBtn.classList.remove('playing');
        mainPlayBtn.innerHTML = '<i class="fa-solid fa-play"></i>';
        removePulseAnimation();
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
});
