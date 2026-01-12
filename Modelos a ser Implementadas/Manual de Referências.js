/* =====================================================
   DADOS — (Futuramente vem da API)
===================================================== */
const creatures = [
  {
    id: 1,
    name: "Dragão Vermelho",
    type: "Dragão • CR 17",
    element: "Fogo",
    size: "Enorme",
    align: "Caótico Mau",
    image: "https://i.pinimg.com/736x/67/5f/ca/675fca22fead26b0c37d626c89dc3983.jpg",
    stats: ["FOR 27", "DES 10", "CON 25", "INT 16", "SAB 13", "CAR 21"],
    abilities: ["Sopro de Fogo", "Presença Aterradora"],
    lore: "Um dragão ancião que domina vulcões e montanhas."
  },
  {
    id: 2,
    name: "Dragão Branco",
    type: "Dragão • CR 13",
    element: "Gelo",
    size: "Grande",
    align: "Caótico Mau",
    image: "https://i.pinimg.com/736x/b9/d8/d2/b9d8d2b41a1156223701096b14636d65.jpg",
    stats: ["FOR 22", "DES 10", "CON 22", "INT 8", "SAB 12", "CAR 12"],
    abilities: ["Sopro Congelante"],
    lore: "Habita regiões geladas e é extremamente territorial."
  },
  {
    id: 3,
    name: "Demônio Abissal",
    type: "Demônio • CR 12",
    element: "Sombras",
    size: "Grande",
    align: "Caótico Mau",
    image: "https://i.pinimg.com/736x/e3/f5/2b/e3f52b00b88931a6255df708b172bb72.jpg",
    stats: ["FOR 24", "DES 14", "CON 20", "INT 14", "SAB 12", "CAR 16"],
    abilities: ["Teleporte", "Resistência Infernal"],
    lore: "Criatura do abismo movida pelo caos."
  },
  {
    id: 4,
    name: "Devorador de Almas",
    type: "Aberração • CR 10",
    element: "Psíquico",
    size: "Médio",
    align: "Neutro Mau",
    image: "https://i.pinimg.com/736x/e8/05/4d/e8054dbb8ecb1c4b5d72987988185bb9.jpg",
    stats: ["FOR 18", "DES 14", "CON 16", "INT 20", "SAB 15", "CAR 10"],
    abilities: ["Drenar Mente"],
    lore: "Se alimenta da consciência de suas vítimas."
  },
  {
    id: 5,
    name: "Elemental de Fogo",
    type: "Elemental • CR 5",
    element: "Fogo",
    size: "Grande",
    align: "Neutro",
    image: "https://i.pinimg.com/736x/63/23/c8/6323c887cabc2d93229b73e7f7686e9a.jpg",
    stats: ["FOR 10", "DES 17", "CON 16"],
    abilities: ["Toque Flamejante"],
    lore: "Manifestação viva das chamas."
  },
  {
    id: 6,
    name: "Elemental de Gelo",
    type: "Elemental • CR 6",
    element: "Gelo",
    size: "Grande",
    align: "Neutro",
    image: "https://i.pinimg.com/736x/a1/20/54/a1205439e1311aa4dd6116b9507958dc.jpg",
    stats: ["FOR 12", "DES 12", "CON 18"],
    abilities: ["Congelar"],
    lore: "Espírito elemental das regiões congeladas."
  },
  {
    id: 7,
    name: "Goblin",
    type: "Humanoide • CR 1/4",
    element: "Nenhum",
    size: "Pequeno",
    align: "Neutro Mau",
    image: "https://i.pinimg.com/736x/6e/01/cf/6e01cf4bf964214c681ecb4a68ddca4f.jpg",
    stats: ["FOR 8", "DES 14", "CON 10"],
    abilities: ["Furtividade"],
    lore: "Criatura pequena e oportunista."
  },
  {
    id: 8,
    name: "Gigante da Colina",
    type: "Gigante • CR 5",
    element: "Terra",
    size: "Enorme",
    align: "Caótico Neutro",
    image: "https://i.pinimg.com/736x/98/86/ef/9886efb6cf705d026d454674c7979800.jpg",
    stats: ["FOR 21", "DES 8", "CON 19"],
    abilities: ["Arremesso de Rochas"],
    lore: "Brutal e de inteligência limitada."
  },
  {
    id: 9,
    name: "Lich",
    type: "Morto-vivo • CR 21",
    element: "Necromancia",
    size: "Médio",
    align: "Neutro Mau",
    image: "https://i.pinimg.com/736x/0e/31/a9/0e31a9ce666041f7e02024bb76f2410e.jpg",
    stats: ["INT 20", "SAB 14", "CAR 16"],
    abilities: ["Magias Arcanas", "Imortalidade"],
    lore: "Feiticeiro que transcendeu a morte."
  },
  {
    id: 10,
    name: "Lobo Sombrio",
    type: "Besta • CR 3",
    element: "Sombras",
    size: "Grande",
    align: "Neutro",
    image: "https://i.pinimg.com/736x/41/ef/f3/41eff33fed3fa449c519693e88330920.jpg",
    stats: ["FOR 16", "DES 14", "CON 13"],
    abilities: ["Ataque em Matilha"],
    lore: "Predador que caça nas trevas."
  }
];

/* =====================================================
   ELEMENTOS
===================================================== */
const listEl = document.getElementById("creatureList");
const searchInput = document.getElementById("searchInput");
const listView = document.getElementById("listView");
const profileView = document.getElementById("profileView");
const backBtn = document.getElementById("backBtn");

/* =====================================================
   RENDER LISTA
===================================================== */
function renderList(filter = "") {
  listEl.innerHTML = "";

  const filtered = creatures.filter(c =>
    c.name.toLowerCase().includes(filter) ||
    c.type.toLowerCase().includes(filter) ||
    c.element.toLowerCase().includes(filter)
  );

  if (!filtered.length) {
    listEl.innerHTML = `<li class="empty">Nenhuma criatura encontrada</li>`;
    return;
  }

  filtered.forEach(c => {
    const li = document.createElement("li");
    li.innerHTML = `
      <div class="name">${c.name}</div>
      <div class="desc">${c.type} • ${c.element}</div>
    `;
    li.onclick = () => openProfile(c);
    listEl.appendChild(li);
  });
}

/* =====================================================
   PERFIL
===================================================== */
function openProfile(c) {
  listView.style.display = "none";
  profileView.style.display = "block";

  document.getElementById("cName").textContent = c.name;
  document.getElementById("cType").textContent = c.type;
  document.getElementById("cElement").textContent = c.element;
  document.getElementById("cSize").textContent = c.size;
  document.getElementById("cAlign").textContent = c.align;
  document.getElementById("cLore").textContent = c.lore;
  document.getElementById("cImage").src = c.image;

  renderStats(c.stats);
  renderAbilities(c.abilities);
}

function renderStats(stats) {
  const ul = document.getElementById("cStats");
  ul.innerHTML = "";
  stats.forEach(s => ul.innerHTML += `<li>${s}</li>`);
}

function renderAbilities(abilities) {
  const ul = document.getElementById("cAbilities");
  ul.innerHTML = "";
  abilities.forEach(a => ul.innerHTML += `<li>${a}</li>`);
}

/* =====================================================
   EVENTOS
===================================================== */
searchInput.addEventListener("input", e => {
  renderList(e.target.value.trim().toLowerCase());
});

backBtn.addEventListener("click", () => {
  profileView.style.display = "none";
  listView.style.display = "block";
});

/* =====================================================
   INIT
===================================================== */
renderList();