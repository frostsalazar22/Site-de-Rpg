<!-- ===================================================== -->
<!-- CARD INFORMATIVO BÁSICO — componente reutilizável     -->
<!-- O JavaScript cria este bloco automaticamente se faltar -->
<!-- Fecha clicando fora do card ou pressionando Esc; sem botão interno. -->
<!-- ===================================================== -->
<div class="rpg-info-overlay" id="cardInfoOverlay" aria-hidden="true">
  <article class="rpg-info-card" role="dialog" aria-modal="true" aria-labelledby="cardInfoName">
    <div class="rpg-card-glow" aria-hidden="true"></div>
    <div class="rpg-card-border" aria-hidden="true"></div>

    <header class="rpg-card-header">
      <h2 id="cardInfoName">Personagem</h2>
      <p id="cardInfoSubtitle">Classe / Tipo</p>
    </header>

    <section class="rpg-card-top">
      <div class="rpg-card-image-frame">
        <img id="cardInfoImage" src="{{ asset('images/player1.jpg') }}" alt="Portrait do personagem">
      </div>

      <div class="rpg-card-attrs" id="cardInfoAttrs" aria-label="Atributos do personagem"></div>
    </section>

    <section class="rpg-card-bars" id="cardInfoBars" aria-label="Recursos do personagem"></section>

    <section class="rpg-card-conditions">
      <div class="rpg-card-section-title">Condições Ativas</div>
      <div class="rpg-card-tags" id="cardInfoConditions"></div>
    </section>
  </article>
</div>
