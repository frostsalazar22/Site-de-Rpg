export const boardTokens = {
  D4: {
    type: 'personagem',
    icon: 'fa-user',
    image: '/images/player1.jpg',
    name: 'Thorin',
    class: 'player',
    size: 1,
    draggable: true
  },
  E3: {
    type: 'personagem',
    icon: 'fa-hat-wizard',
    image: '/images/player2.jpg',
    name: 'Lyralei',
    class: 'player',
    size: 1,
    draggable: true
  },
  F4: {
    type: 'personagem',
    icon: 'fa-mask',
    image: '/images/player2.jpg',
    name: 'Pip',
    class: 'player',
    size: 1,
    draggable: true
  },
  E5: {
    type: 'boss',
    icon: 'fa-dragon',
    image: '/images/enemy.jpg',
    name: 'Dragão Ancião',
    class: 'enemy boss',
    size: 2,
    draggable: true,
    covers: ['E5', 'E6', 'F5', 'F6']
  },
  H2: {
    type: 'normal',
    icon: 'fa-spider',
    image: '/images/enemy.jpg',
    name: 'Aranha Gigante',
    class: 'enemy enemy-normal',
    size: 1,
    draggable: true
  },
  A7: {
    type: 'normal',
    icon: 'fa-ghost',
    image: '/images/player1.jpg',
    name: 'Espectro',
    class: 'enemy enemy-normal',
    size: 1,
    draggable: true
  },
  B1: {
    type: 'normal',
    icon: 'fa-skull',
    image: '/images/enemy.jpg',
    name: 'Esqueleto',
    class: 'enemy enemy-normal',
    size: 1,
    draggable: true
  }
};
