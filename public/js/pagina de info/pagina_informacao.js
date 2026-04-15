/**
 * CIRCUITO RPG - Main JavaScript
 * Funcionalidades: Navegação Mobile, Carrossel, Animações de Scroll
 */

document.addEventListener('DOMContentLoaded', function() {
  
  // ========== NAVEGAÇÃO MOBILE ==========
  const navToggle = document.getElementById('navToggle');
  const navLinks = document.querySelector('.nav-links');
  const navActions = document.querySelector('.nav-actions');
  
  if (navToggle) {
    navToggle.addEventListener('click', function() {
      this.classList.toggle('active');
      navLinks.classList.toggle('active');
      navActions.classList.toggle('active');
    });
  }

  // ========== SLIDER DE IMAGENS DO HERO (Loop 30s) ==========
  const heroSlider = document.querySelector('.hero-image-slider');
  if (heroSlider) {
    const heroImages = heroSlider.querySelectorAll('.slide-img');
    let currentHeroImage = 0;
    
    function switchHeroImage() {
      heroImages[currentHeroImage].classList.remove('active');
      currentHeroImage = (currentHeroImage + 1) % heroImages.length;
      heroImages[currentHeroImage].classList.add('active');
    }
    
    // Troca a cada 30 segundos
    setInterval(switchHeroImage, 30000);
  }

  // ========== CARROSSEL SHOWCASE (Rolagem Infinita) ==========
  const track = document.querySelector('.showcase-track');
  const cards = document.querySelectorAll('.showcase-card');
  const prevBtn = document.getElementById('prevCard');
  const nextBtn = document.getElementById('nextCard');
  const dotsContainer = document.getElementById('navDots');
  
  if (track && cards.length > 0) {
    let currentIndex = 0;
    const totalCards = cards.length;
    let isTransitioning = false;

    // Ocultar container de dots (sem marcadores)
    if (dotsContainer) {
      dotsContainer.style.display = 'none';
    }

    function updateSlider() {
      // Atualizar classes dos cards
      cards.forEach((card, i) => {
        card.classList.remove('active', 'prev', 'next');
        if (i === currentIndex) {
          card.classList.add('active');
        } else if (i === (currentIndex - 1 + totalCards) % totalCards) {
          card.classList.add('prev');
        } else if (i === (currentIndex + 1) % totalCards) {
          card.classList.add('next');
        }
      });
      
      // Mover o track
      const offset = -currentIndex * 100;
      track.style.transform = `translateX(${offset}%)`;
    }

    function nextCard() {
      if (isTransitioning) return;
      isTransitioning = true;
      
      currentIndex = (currentIndex + 1) % totalCards;
      updateSlider();
      
      setTimeout(() => { isTransitioning = false; }, 500);
    }

    function prevCard() {
      if (isTransitioning) return;
      isTransitioning = true;
      
      currentIndex = (currentIndex - 1 + totalCards) % totalCards;
      updateSlider();
      
      setTimeout(() => { isTransitioning = false; }, 500);
    }

    if (prevBtn) prevBtn.addEventListener('click', prevCard);
    if (nextBtn) nextBtn.addEventListener('click', nextCard);

    // Auto-play (6 segundos)
    setInterval(nextCard, 6000);

    // Estado inicial
    updateSlider();
  }

  // ========== ANIMAÇÕES DE SCROLL (Intersection Observer) ==========
  const observerOptions = {
    threshold: 0.1,
    rootMargin: '0px 0px -50px 0px'
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.classList.add('visible');
      }
    });
  }, observerOptions);

  // Observar elementos com classe .animate para animações de entrada
  document.querySelectorAll('.section-header.animate, .objetivo-card.animate, .feature-item.animate, .tech-card.animate').forEach(el => {
    observer.observe(el);
  });

});
