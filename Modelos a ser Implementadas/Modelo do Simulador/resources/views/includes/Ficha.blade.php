<?php
// ==========================================================
// 🔹 Dados do Personagem
// ==========================================================
$personagem = [
  "nome" => "Arthas Valemir",
  "raca" => "Humano",
  "classe" => "Paladino",
  "nivel" => 7,
  "alinhamento" => "Leal e Bom",
  "antecedente" => "Cavaleiro",
  "retrato" => "https://i.pinimg.com/736x/ef/0c/44/ef0c44e97510ace9b95bd9c4d99780f2.jpg",
  "historia" => "Arthas foi um cavaleiro devoto de Tyr, conhecido por sua coragem e compaixão. Após a destruição de seu vilarejo por mortos-vivos, jurou purificar o mal do mundo.",
  "ideais" => "Justiça e redenção.",
  "vinculos" => "Sua espada sagrada e o templo de Tyr.",
  "defeitos" => "Zelo excessivo, reluta em perdoar o mal."
];

// ==========================================================
// ❤️ Vitalidade
// ==========================================================
$vitalidade = [
  "pv" => "52 / 52",
  "pe" => "10 / 10"
];

// ==========================================================
// 💪 Atributos
// ==========================================================
$atributos = [
  ["FOR", 18, "+4"],
  ["DES", 12, "+1"],
  ["CON", 16, "+3"],
  ["INT", 10, "+0"],
  ["SAB", 14, "+2"],
  ["CAR", 17, "+3"]
];

// ==========================================================
// 🛡️ Defesas
// ==========================================================
$defesas = [
  ["icon" => "fa-shield-halved", "valor" => "18", "label" => "CA"],
  ["icon" => "fa-bolt", "valor" => "+1", "label" => "Iniciativa"],
  ["icon" => "fa-person-running", "valor" => "9m", "label" => "Deslocamento"],
  ["icon" => "fa-wand-sparkles", "valor" => "Sagrado, Veneno", "label" => "Resistências"]
];

// ==========================================================
// 📜 Habilidades e Magias
// ==========================================================
$habilidades = [
  ["titulo" => "Imposição das Mãos", "descricao" => "Cura 35 PV por descanso longo."],
  ["titulo" => "Golpe Divino", "descricao" => "+1d8 dano radiante."],
  ["titulo" => "Aura de Proteção", "descricao" => "+3 em testes de resistência aliados."],
  ["titulo" => "Magias Preparadas", "descricao" => "Cura, Escudo da Fé, Benção, Proteção contra o Mal."]
];

// ==========================================================
// 🎒 Inventário
// ==========================================================
$inventario = [
  ["icon" => "fa-sword", "nome" => "Espada Longa +1", "qtd" => "1", "tipo" => "Arma", "durabilidade" => "95%"],
  ["icon" => "fa-shield", "nome" => "Escudo de Bronze", "qtd" => "1", "tipo" => "Armadura", "durabilidade" => "70%"],
  ["icon" => "fa-flask", "nome" => "Poção de Cura", "qtd" => "3", "tipo" => "Consumível", "durabilidade" => "100%", "classe" => "consumable"],
  ["icon" => "fa-cross", "nome" => "Amuleto de Luz", "qtd" => "1", "tipo" => "Artefato", "durabilidade" => "85%"],
  ["icon" => "fa-coins", "nome" => "Bolsa de Moedas", "qtd" => "50 PO / 12 PP", "tipo" => "Tesouro", "durabilidade" => "100%", "classe" => "gold"]
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Ficha de Personagem - <?= $personagem["nome"]; ?></title>
  <link rel="stylesheet" href="{{ asset('css/ficha.css') }}">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel+Decorative:wght@700&family=IM+Fell+English&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>

<body>
  <main class="character-sheet">

    <!-- Cabeçalho -->
    <header class="character-header">
      <div class="portrait">
        <img src="<?= $personagem['retrato']; ?>" alt="Retrato do Personagem">
      </div>
      <div class="basic-info">
        <h1><?= $personagem['nome']; ?></h1>
        <p><strong>Raça:</strong> <?= $personagem['raca']; ?></p>
        <p><strong>Classe:</strong> <?= $personagem['classe']; ?></p>
        <p><strong>Nível:</strong> <?= $personagem['nivel']; ?></p>
        <p><strong>Alinhamento:</strong> <?= $personagem['alinhamento']; ?></p>
        <p><strong>Antecedente:</strong> <?= $personagem['antecedente']; ?></p>
      </div>
    </header>

    <!-- Vitalidade -->
    <section class="vitality">
      <h2><i class="fa-solid fa-heart-pulse"></i> Vitalidade</h2>
      <div class="vitality-stats">
        <div class="vitality-item">
          <i class="fa-solid fa-heart"></i>
          <div class="vitality-value"><?= $vitalidade['pv']; ?></div>
          <span class="vitality-label">Pontos de Vida (PV)</span>
        </div>
        <div class="vitality-item">
          <i class="fa-solid fa-burst"></i>
          <div class="vitality-value"><?= $vitalidade['pe']; ?></div>
          <span class="vitality-label">Pontos de Energia (PE)</span>
        </div>
      </div>
    </section>

    <!-- Atributos -->
    <section class="attributes">
      <h2><i class="fa-solid fa-dumbbell"></i> Atributos</h2>
      <div class="stats">
        <?php foreach ($atributos as $attr): ?>
          <div class="stat">
            <span><?= $attr[0]; ?></span>
            <strong><?= $attr[1]; ?></strong>
            <small><?= $attr[2]; ?></small>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Defesas -->
    <section class="defenses">
      <h2><i class="fa-solid fa-shield-halved"></i> Defesas</h2>
      <div class="defense-stats">
        <?php foreach ($defesas as $def): ?>
          <div class="defense-item">
            <i class="fa-solid <?= $def['icon']; ?>"></i>
            <div class="defense-value"><?= $def['valor']; ?></div>
            <span class="defense-label"><?= $def['label']; ?></span>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Habilidades -->
    <section class="abilities">
      <h2><i class="fa-solid fa-book-spells"></i> Habilidades e Magias</h2>
      <div class="abilities-grid">
        <?php foreach ($habilidades as $hab): ?>
          <div class="ability-card">
            <h3><?= $hab['titulo']; ?></h3>
            <p><?= $hab['descricao']; ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- Inventário -->
    <section class="inventory">
      <h2><i class="fa-solid fa-sack-dollar"></i> Inventário</h2>
      <div class="inventory-container">
        <?php foreach ($inventario as $item): ?>
          <div class="item-card">
            <div class="item-icon"><i class="fa-solid <?= $item['icon']; ?>"></i></div>
            <div class="item-info">
              <h3><?= $item['nome']; ?></h3>
              <div class="item-meta">
                <span>Qtd: <?= $item['qtd']; ?></span>
                <span>Tipo: <?= $item['tipo']; ?></span>
              </div>
              <div class="durability-bar <?= $item['classe'] ?? ''; ?>">
                <span style="width: <?= $item['durabilidade']; ?>;"></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </section>

    <!-- História -->
    <section class="story">
      <h2><i class="fa-solid fa-feather"></i> História e Personalidade</h2>
      <p><?= $personagem['historia']; ?></p>
      <p>
        <strong>Ideais:</strong> <?= $personagem['ideais']; ?><br>
        <strong>Vínculos:</strong> <?= $personagem['vinculos']; ?><br>
        <strong>Defeitos:</strong> <?= $personagem['defeitos']; ?>
      </p>
    </section>

    <!-- Notas -->
    <section class="notes">
      <h2><i class="fa-solid fa-scroll"></i> Anotações</h2>
      <textarea placeholder="Escreva aqui observações ou anotações do mestre..."></textarea>
    </section>

    <footer class="footer">
      <p>© <?= date("Y"); ?> Ficha de Personagem D&D | Criado por Frost</p>
    </footer>

  </main>
</body>
</html>
