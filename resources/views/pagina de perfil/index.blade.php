<!DOCTYPE html>
<html lang="pt-BR">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Circuito RPG - Perfil</title>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/pagina de perfil/pagina_perfil.css') }}">
</head>

<body>
  <div class="container">
    <header>
      <div class="back-link"><a href="/opcoes">Voltar às Opções</a></div>
      <div class="profile-icon">👤</div>
      <h1>FrostSalazar</h1>
      <p>Aventureiro Veterano</p>
    </header>

    <!-- NAV -->
    <nav>
      <a href="#" class="active" data-section="info">Informações Pessoais</a>
      <a href="#" data-section="stats">Estatísticas</a>
      <a href="#" data-section="config">Configurações</a>
    </nav>

    <!-- SEÇÃO: INFORMAÇÕES PESSOAIS -->
    <div id="info" class="section active">
      <h2>Informações Pessoais</h2>
      <label for="username">Nome de Usuário</label>
      <input type="text" id="username" value="FrostSalazar">

      <label for="email">Email</label>
      <input type="email" id="email" value="frost@circuitorp.com">

      <label for="bio">Biografia</label>
      <textarea id="bio">Mestre de RPG apaixonado por criar aventuras épicas e histórias inesquecíveis.</textarea>
      <div class="character-count">78 / 500 caracteres</div>

      <div class="buttons">
        <button class="save">Salvar Alterações</button>
        <button class="cancel">Cancelar</button>
      </div>
    </div>

    <!-- SEÇÃO: ESTATÍSTICAS -->
    <div id="stats" class="section">
      <h2>Estatísticas</h2>
      <div class="stats">
        <p>Última modificação em ficha: <strong>15/08/2025</strong></p>
        <p>Última adição de ficha: <strong>10/08/2025</strong></p>
        <p>Total de fichas criadas: <strong>47</strong></p>
        <p>Fichas de criaturas: <strong>12</strong></p>
        <p>Fichas de personagens: <strong>8</strong></p>
        <p>Fichas de equipamentos: <strong>6</strong></p>
        <p>Fichas de habilidades: <strong>7</strong></p>
        <p>Fichas de magias: <strong>5</strong></p>
        <p>Fichas de cenários: <strong>9</strong></p>
      </div>
    </div>

    <!-- SEÇÃO: CONFIGURAÇÕES -->
    <div id="config" class="section">
      <h2>Configurações</h2>
      <label for="name">Nome</label>
      <input type="text" id="name" value="Frost Salazar">

      <label for="nickname">Nickname</label>
      <input type="text" id="nickname" value="Frost">

      <label for="emailConfig">Email</label>
      <input type="email" id="emailConfig" value="frost@circuitorp.com">

      <label for="password">Nova Senha</label>
      <input type="password" id="password">

      <label for="confirmPassword">Confirmar Senha</label>
      <input type="password" id="confirmPassword">

      <label for="phone">Telefone</label>
      <input type="text" id="phone" value="(11) 99999-9999">

      <div class="buttons">
        <button class="save">Salvar Alterações</button>
        <button class="cancel">Cancelar</button>
      </div>
    </div>
  </div>

  <!-- JS PARA TROCAR AS SEÇÕES -->
  <script>
    const navLinks = document.querySelectorAll("nav a");
    const sections = document.querySelectorAll(".section");
    navLinks.forEach(link => {
      link.addEventListener("click", (e) => {
        e.preventDefault();
        // Remove a classe "active" de todos os botões
        navLinks.forEach(item => item.classList.remove("active"));
        link.classList.add("active");
        // Esconde todas as seções
        sections.forEach(section => section.classList.remove("active"));
        // Mostra a seção correspondente
        const target = link.getAttribute("data-section");
        document.getElementById(target).classList.add("active");
      });
    });
  </script>
</body>

</html>