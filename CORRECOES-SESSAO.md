# Atualização das salas e personagens por ID

## Aplicar ao projeto existente
1. Faça backup da pasta do projeto e do banco de dados.
2. Extraia os arquivos deste ZIP sobre o projeto. Preserve o `.env` que contém a configuração do seu ambiente.
3. Abra o terminal na pasta que contém `artisan` e execute:

```bash
php artisan migrate
php artisan optimize:clear
```

4. Reinicie o servidor que você utiliza (Apache/XAMPP ou `php artisan serve --host=0.0.0.0 --port=8000`). Recarregue os navegadores do mestre e dos jogadores com Ctrl+F5.

Esta atualização tem uma migração nova; apenas substituir PHP/JS não cria as tabelas. Não use migrate:fresh: ele apaga os dados. Não é necessário alterar migrações antigas nem recriar usuários, salas ou fichas.

## Estrutura persistida
| Tabela | Dados e relação |
| --- | --- |
| arena_boards | ID e nome da sala, código, ID do mestre e estado compartilhado do tabuleiro. |
| arena_room_members | ID da sala + ID do usuário + papel master/player. Uma conta pode participar de várias salas. |
| arena_room_maps | ID da sala + configurações do mapa, imagem/URL, tamanho e grade. |
| arena_room_characters | ID próprio do personagem na sala, ID do token, tipo/ID/origem da ficha, dados do personagem e player_user_id, a conta que o controla. Inimigos são registrados mas não ficam disponíveis para escolha. |
| arena_character_selections | ID da sala + ID do jogador + arena_room_character_id (FK para o personagem escolhido nessa sala). |
| arena_personal_sheets | Ficha e alterações pessoais do jogador, isoladas por sala e personagem. |

Exemplo: Fernando cria Ravina dos Uivantes → arena_boards.master_user_id aponta para Fernando e arena_room_members registra seu papel master. Quando ele define o mapa ou adiciona Thor, o servidor grava os dados na sala e nas tabelas relacionadas. Frost entra com o código → seu vínculo player é salvo. Frost escolhe Thor → arena_room_characters.player_user_id aponta para Frost e arena_character_selections.arena_room_character_id aponta para Thor nessa sala.

O ID da ficha de origem é acompanhado do tipo e da origem porque o mesmo número pode existir no manual e na biblioteca de usuários. O ID do personagem na sala é separado: duas salas podem usar a mesma ficha sem compartilhar o controle ou o inventário.

## Dados antigos
A migração importa os mapas, personagens e atribuições que já estavam gravados em arena_boards.state, além de escolhas existentes e participantes com registro de presença. O cadastro do mestre também é importado.

Elementos que existam somente na tela do navegador e nunca tenham sido confirmados pelo servidor não estão no banco para a migração importar. Nesse caso, após atualizar e confirmar que o mapa está conectado, adicione novamente o personagem pela aba de fichas.

## Funcionamento
- O ingresso inicial de novos participantes continua exigindo o código da sala.
- A participação e a escolha são recuperáveis pelo banco depois de novo login na mesma conta.
- A lista consulta os personagens persistidos da sala e atualiza automaticamente a cada três segundos enquanto a tela de escolha está visível.
- Personagens sem dono podem ser escolhidos; os atribuídos a outro usuário e os inimigos não podem.
- A confirmação usa transação, bloqueio e versão do tabuleiro. Duas contas não podem assumir o mesmo personagem.
- Alterações do mapa e do cadastro relacional são confirmadas na mesma transação dos comandos.
- O botão Escolher personagem da ficha pessoal reabre a seleção da mesma sala.
- O mestre pode mudar a atribuição de um personagem no painel de controle dos totens. Trocar a ficha selecionada não libera automaticamente outros personagens controlados pela conta.

## Arquivos principais
```text
app/
  Models/
    ArenaBoard.php
    ArenaCharacterSelection.php
    ArenaRoomCharacter.php
    ArenaRoomMap.php
    ArenaRoomMember.php
  Services/
    ArenaAccess.php
    ArenaPersonalSheets.php
    ArenaRoomRegistry.php
  Http/Controllers/
    ArenaBoardController.php
    ArenaPersonalSheetController.php
    ArenaRoomController.php
    SimuladorController.php
database/migrations/
  2026_10_23_150000_create_arena_room_relations.php
routes/web.php
public/js/pagina de simulador/
  arena_network.js
  menu de seleçao/menu de seleçao.js
resources/views/
  pagina de modosimulador/index.blade.php
  pagina de simulador/index.blade.php
  pagina de simulador/painel-iniciativa/ficha-pessoal.blade.php
tests/
  Feature/ArenaRoomRelationsTest.php
  Feature/ArenaRoomAccessTest.php
  network/selector.cjs
```

## Testes e diagnóstico
Validado com PHP 8.3.6 e SQLite em memória: 19 testes Laravel, 234 verificações. Inclui a importação dos dados antigos pela migração, persistência de sala/mapa/participantes, reserva do personagem, recuperação em nova sessão PHP, ficha pessoal, controle de acesso, remoção de personagem e presença. A verificação de sintaxe JavaScript e o teste Node do seletor, retomada da sala e atualização da lista também passaram. O servidor MySQL e os navegadores da sua rede ainda precisam da conferência manual abaixo.

```bash
php artisan migrate:status
php artisan test --filter="ArenaRoomRelationsTest|ArenaRoomAccessTest|ArenaPersonalSheetTest|ArenaBoardNetworkTest|PresencaRedeTest"
node tests/network/selector.cjs
```

Conferência manual:
1. Como mestre, crie uma sala com código, defina o mapa e adicione dois personagens jogáveis.
2. Verifique o registro do mapa em arena_room_maps e os personagens em arena_room_characters, usando o mesmo arena_board_id.
3. Como Frost, entre com o código e escolha Thor. Confira player_user_id e a FK da seleção.
4. Com outro jogador, confira que Thor não fica disponível. O outro personagem livre deve aparecer.
5. Faça novo login como Frost e reabra a mesma sala. A ficha de Thor deve ser recuperada.
6. Entre sem personagem, abra a ficha pessoal e clique Escolher personagem. A seleção deve abrir na mesma sala.
7. Se a lista continuar vazia, confirme migrate:status, o mesmo banco no .env dos acessos, personagens efetivamente salvos em arena_room_characters e eventuais erros de POST /arena/board na aba Rede do navegador. Consulte storage/logs/laravel.log para erros do servidor.
