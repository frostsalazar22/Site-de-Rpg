@extends('layouts.app')

@section('title', 'Autores do Projeto')

@section('css')
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Orbitron:wght@400;500;600;700;800;900&family=Rajdhani:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link rel="stylesheet" href="{{ asset('css/pagina de info/pagina_autores_corrigido.css') }}">
@endsection

@section('content')

<main class="autores-page">
  <!-- Background Effects -->
  <div class="hud-grid"></div>
  <div class="scan-line"></div>
  <div class="particles-container" id="particles"></div>
  <div class="ambient-glow"></div>

  <!-- Navigation -->
  <a href="{{ route('informacoes') }}" class="btn-voltar" aria-label="Voltar">
    <i class="fas fa-arrow-left"></i>
    <span class="btn-tooltip">Voltar</span>
  </a>

  <!-- Header Section -->
  <section class="page-head">
    <div class="title-wrapper">
      <span class="section-kicker">EQUIPE DE DESENVOLVIMENTO</span>
      <h1 class="section-title">
        <span class="title-line">Autor do</span>
        <span class="accent title-accent">Projeto</span>
      </h1>
    </div>
    <p class="section-subtitle">
        Perfil do criador e painel lateral com as referências utilizadas no desenvolvimento.
      <span class="subtitle-decoration"></span>
    </p>
  </section>

  <!-- Main Content -->
  <section class="content-shell">
    <!-- Author Card -->
    <article class="autor-card" data-tilt>
      <div class="card-frame">
        <div class="frame-corner fc-tl"></div>
        <div class="frame-corner fc-tr"></div>
        <div class="frame-corner fc-bl"></div>
        <div class="frame-corner fc-br"></div>
        <div class="frame-glow"></div>
      </div>

      <div class="autor-media">
        <div class="image-wrapper">
          <img src="https://i.pinimg.com/736x/bf/59/fc/bf59fc120bff968c1cd04b7429538fe5.jpg" alt="Frost Salazar">
          <div class="image-overlay"></div>
          <div class="image-glitch"></div>
        </div>
        <div class="autor-card-footer">
          <div class="footer-accent"></div>
          <strong>Overview</strong>
          <span>Concepção visual, arquitetura geral e integração dos módulos.</span>
        </div>
      </div>

      <div class="autor-content">
        <div class="autor-nameplate">
          <span class="name-text">FROST SALAZAR</span>
          <div class="nameplate-shine"></div>
        </div>

        <div class="autor-tags">
          <span class="tag"><i class="fas fa-code"></i> Full Stack</span>
          <span class="tag"><i class="fas fa-paint-brush"></i> UI/UX</span>
          <span class="tag"><i class="fas fa-dice-d20"></i> RPG Enthusiast</span>
        </div>

        <div class="autor-secoes">
          <div class="autor-secao" data-animate>
            <div class="secao-header">
              <div class="secao-icon"><i class="fas fa-user-astronaut"></i></div>
              <h3>O Usuário</h3>
            </div>
            <p>
              Frost é engenheiro mecânico e futuro engenheiro de software,
              com forte inclinação para tecnologia, sistemas complexos
              e desenvolvimento criativo.
            </p>
          </div>

          <div class="autor-secao" data-animate>
            <div class="secao-header">
              <div class="secao-icon"><i class="fas fa-heart"></i></div>
              <h3>Gostos & Interesses</h3>
            </div>
            <p>
              Apaixonado por jogos, RPG e seus aspectos técnicos e narrativos,
              Frost tem grande interesse em desenvolvimento 3D, imersão visual
              e construção de experiências interativas.
            </p>
          </div>

          <div class="autor-secao" data-animate>
            <div class="secao-header">
              <div class="secao-icon"><i class="fas fa-rocket"></i></div>
              <h3>Contribuição no Projeto</h3>
            </div>
            <div class="contribuicao-lista">
              <div class="contrib-item">
                <div class="contrib-marker"></div>
                <p>Responsável pela idealização e planejamento completo do projeto,
                definindo a arquitetura da aplicação, organização estrutural e
                direcionamento técnico da plataforma.</p>
              </div>
              <div class="contrib-item">
                <div class="contrib-marker"></div>
                <p>Desenvolveu a concepção visual e a identidade do sistema,
                garantindo coerência estética, usabilidade e uma experiência
                consistente ao usuário.</p>
              </div>
              <div class="contrib-item">
                <div class="contrib-marker"></div>
                <p>Implementou a API e os sistemas centrais da aplicação,
                estruturando banco de dados, regras de negócio e lógicas
                que sustentam integralmente o funcionamento da plataforma.</p>
              </div>
            </div>
          </div>
        </div>

        <div class="autor-contato">
          <div class="contato-item" data-contact="whatsapp">
            <div class="contato-icon"><i class="fab fa-whatsapp"></i></div>
            <div class="contato-info">
              <span class="contato-label">WhatsApp</span>
              <span class="contato-valor">em breve</span>
            </div>
          </div>
          <div class="contato-item" data-contact="discord">
            <div class="contato-icon"><i class="fab fa-discord"></i></div>
            <div class="contato-info">
              <span class="contato-label">Discord</span>
              <span class="contato-valor">Frost#0000</span>
            </div>
          </div>
          <div class="contato-item" data-contact="github">
            <div class="contato-icon"><i class="fab fa-github"></i></div>
            <div class="contato-info">
              <span class="contato-label">GitHub</span>
              <span class="contato-valor">@frostdev</span>
            </div>
          </div>
          <div class="contato-item" data-contact="email">
            <div class="contato-icon"><i class="fas fa-envelope"></i></div>
            <div class="contato-info">
              <span class="contato-label">Email</span>
              <span class="contato-valor">contato@frost.dev</span>
            </div>
          </div>
        </div>
      </div>
    </article>

    <!-- References Sidebar -->
    <aside class="refs-sidebar" aria-label="Referências do projeto">
      <div class="refs-head">
        <div class="refs-icon"><i class="fas fa-bookmark"></i></div>
        <div class="refs-titles">
          <span class="refs-kicker">REFERÊNCIAS</span>
          <h2>Referências utilizadas</h2>
        </div>
      </div>

      <div class="refs-list">
        <article class="ref-item" data-ref="roll20">
          <div class="ref-number">01</div>
          <div class="ref-content">
            <span class="ref-label">RPG DE MESA ONLINE</span>
            <strong class="ref-name">Roll20</strong>
            <p class="ref-note">Interface e organização de elementos de mesa digital.</p>
            <div class="ref-link">
              <i class="fas fa-external-link-alt"></i>
              <span>roll20.net</span>
            </div>
          </div>
        </article>

        <article class="ref-item" data-ref="firecast">
          <div class="ref-number">02</div>
          <div class="ref-content">
            <span class="ref-label">SIMULADOR RPG</span>
            <strong class="ref-name">Firecast RPG</strong>
            <p class="ref-note">Referência de experiência para fluxo de sessão.</p>
            <div class="ref-link">
              <i class="fas fa-external-link-alt"></i>
              <span>firecast.com.br</span>
            </div>
          </div>
        </article>

        <article class="ref-item" data-ref="murderhobo">
          <div class="ref-number">03</div>
          <div class="ref-content">
            <span class="ref-label">MAPAS E DICAS</span>
            <strong class="ref-name">Murder Hobo Show</strong>
            <p class="ref-note">Tutoriais de montagem de mapa no YouTube.</p>
            <div class="ref-link">
              <i class="fab fa-youtube"></i>
              <span>youtube.com</span>
            </div>
          </div>
        </article>

        <article class="ref-item" data-ref="pinterest">
          <div class="ref-number">04</div>
          <div class="ref-content">
            <span class="ref-label">BANCO DE IMAGENS</span>
            <strong class="ref-name">Pinterest</strong>
            <p class="ref-note">Referência visual para mood, arte e composição.</p>
            <div class="ref-link">
              <i class="fab fa-pinterest"></i>
              <span>pinterest.com</span>
            </div>
          </div>
        </article>
      </div>

      <div class="refs-footer">
        <div class="footer-line"></div>
        <span class="footer-text">4 referências catalogadas</span>
      </div>
    </aside>
  </section>

  <!-- Decorative Elements -->
  <div class="decorative-elements">
    <div class="deco-circle c1"></div>
    <div class="deco-circle c2"></div>
    <div class="deco-line l1"></div>
    <div class="deco-line l2"></div>
  </div>
</main>

@endsection

@section('scripts')
<script>
// Verificar se o DOM está carregado
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initializePage);
} else {
  initializePage();
}

function initializePage() {
  // Marcar que o JavaScript carregou
  document.body.classList.add('js-loaded');
  
  try {
    // Particles System
    const particlesContainer = document.getElementById('particles');
    if (particlesContainer) {
      const particleCount = 25;
      
      for (let i = 0; i < particleCount; i++) {
        const particle = document.createElement('div');
        particle.className = 'particle';
        particle.style.left = Math.random() * 100 + '%';
        particle.style.animationDuration = (Math.random() * 20 + 10) + 's';
        particle.style.animationDelay = Math.random() * 5 + 's';
        particle.style.opacity = Math.random() * 0.5 + 0.1;
        particlesContainer.appendChild(particle);
      }
    }

    // Intersection Observer for animations (com fallback)
    if ('IntersectionObserver' in window) {
      const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
      };

      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('animate-in');
          }
        });
      }, observerOptions);

      document.querySelectorAll('[data-animate]').forEach(el => {
        observer.observe(el);
      });
    } else {
      // Fallback: animar todos os elementos imediatamente
      document.querySelectorAll('[data-animate]').forEach(el => {
        el.classList.add('animate-in');
      });
    }

    // 3D Tilt Effect for Author Card (com verificações)
    const card = document.querySelector('.autor-card');
    if (card && window.matchMedia && window.matchMedia('(hover: hover)').matches) {
      card.addEventListener('mousemove', (e) => {
        try {
          const rect = card.getBoundingClientRect();
          const x = e.clientX - rect.left;
          const y = e.clientY - rect.top;
          const centerX = rect.width / 2;
          const centerY = rect.height / 2;
          const rotateX = (y - centerY) / 20;
          const rotateY = (centerX - x) / 20;
          
          card.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
        } catch (error) {
          console.warn('Erro no efeito tilt:', error);
        }
      });

      card.addEventListener('mouseleave', () => {
        card.style.transform = 'perspective(1000px) rotateX(0) rotateY(0)';
      });
    }

    // Contact items interaction
    document.querySelectorAll('.contato-item').forEach(item => {
      item.addEventListener('click', function() {
        try {
          const contact = this.dataset.contact;
          // Add ripple effect
          this.style.transform = 'scale(0.95)';
          setTimeout(() => {
            this.style.transform = '';
          }, 150);
        } catch (error) {
          console.warn('Erro no contato:', error);
        }
      });
    });

    // Reference items hover enhancement
    document.querySelectorAll('.ref-item').forEach(item => {
      item.addEventListener('mouseenter', function() {
        this.style.zIndex = '10';
      });
      item.addEventListener('mouseleave', function() {
        this.style.zIndex = '';
      });
    });
    
  } catch (error) {
    console.error('Erro ao inicializar a página:', error);
    // Garantir que pelo menos o conteúdo básico seja exibido
    document.querySelectorAll('[data-animate]').forEach(el => {
      el.classList.add('animate-in');
    });
  }
}
</script>
@endsection