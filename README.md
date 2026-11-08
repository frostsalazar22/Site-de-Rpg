> Atualização de salas: consulte **LEIA-ME-ATUALIZACAO-SESSOES.md** para mapa vazio, código obrigatório e escolha Local/Rede no iniciador.

# 🌟 Projeto Site de RPG — Enciclopédia Interativa

Enciclopédia interativa para campanhas de RPG, desenvolvida com **Laravel**, focada em organização de conteúdo, gestão de entidades e um **Simulador de Sessões** integrado.

O projeto funciona como uma base central para mestres e jogadores criarem, editarem e consultarem informações do mundo do jogo em tempo real.

📄 **Documentação teórica:**  
📄 [Parte Teórica do Projeto (Google Docs)](https://docs.google.com/document/d/1E-8c-KsfJjHO_dufxeVh4K3JEJkoXMRokEeYSCTLty8/edit?usp=sharing)

---

## 📌 Funcionalidades Principais

O sistema oferece **CRUD completo** para as seguintes entidades:

- **Criaturas** 
- **Equipamentos** 
- **Personagens** 
- **Magias** 
- **Habilidades** 
- **Cenários**

Para cada entidade é possível: **criar, visualizar, editar, excluir e exportar dados**.

---

## 🎮 Simulador de Sessões (Integrado)

O projeto inclui um **Simulador de RPG**, com layout dividido em painéis e sistema de abas:

- Chat de sessão  
- Fichas de personagens  
- Mapa interativo  
- Música ambiente  
- Configurações da sessão  
- Painel de iniciativa  

🔧 Algumas interações avançadas seguem em desenvolvimento, mas a estrutura base já está integrada ao sistema.

---

## 💾 Funcionalidade Extra: Exportação e Importação de Dados

O sistema utiliza **JSON** como formato oficial de **backup e restauração**.

### 📤 Exportação
Gera um arquivo `.json` contendo:
- Criaturas  
- Equipamentos  
- Personagens  
- Magias  
- Habilidades  
- Cenários  

### 📥 Importação
- Lê o arquivo `.json`
- Insere ou atualiza os registros no banco de dados
- Disponível via interface administrativa ou controller dedicado

📌 **Observação:**  
O fluxo antigo baseado em Seeder PHP (`GuiaRPGSeeder.php`) foi mantido apenas como referência histórica.  
O método ativo e recomendado é **JSON**.

**Controllers relacionados:**
- `ExportSeederController`
- `SeederExecController`

---

## 📑 Estrutura de Páginas (HTML/CSS)

Conjunto de páginas desenvolvidas em **HTML e CSS**, com **layout e identidade visual definidos**.  
Algumas páginas encontram-se em estágio **beta**, já estilizadas e com conteúdo informativo, porém **ainda sem integração funcional completa com o backend**.

- ℹ️ **Página de Informações** *(Conteúdo institucional e estilização inicial)*
- 🔐 **Página de Login** *(layout pronto e fluxo visual definido)*
- 📝 **Página de Registro** *(layout pronto e estrutura de formulário)*
- ⚙️ **Página de Opções** *(interface de configurações e navegação)*
- 🎮 **Página de Simulação / Partida** *(beta — estrutura visual do modo de jogo)*
- 📚 **Página de Biblioteca** *(funcional — listagem e visualização de entidades)*
- 👤 **Página de Perfil** *(layout de perfil e informações básicas do usuário)*

---

## 🆕 Melhorias e Refatorações

- Simulador importado e integrado ao fluxo principal
- Novo modelo `ChatMessage` para mensagens em sessão
- Padronização de nomenclatura (`Player` → `Personagem`)
- Controllers especializados por responsabilidade
- Views, CSS e JS modularizados por página/componente
- Layout mestre com divisão em **3 painéis (20% / 60% / 20%)**

---

## 🚀 Como rodar o projeto

### 1. Preparar o projeto pela primeira vez

Caso você tenha acabado de clonar este repositório, siga estes passos no computador que funcionará como servidor:

### Pré-requisitos (Laravel Herd)
- Instale e abra o **Laravel Herd**
- Garanta que o Herd esteja com **PHP** e **Composer** ativos

### Instale as dependências do projeto
```bash
composer install
```

### Configure o arquivo de ambiente
Se ainda nao existir, copie o arquivo de exemplo:

No Linux/macOS:
```bash
cp .env.example .env
```

No Windows PowerShell:
```powershell
Copy-Item .env.example .env
```

### Gere a chave da aplicação
```bash
php artisan key:generate
```

### Configure o banco local
O Laravel Herd executa o PHP/Laravel, enquanto o MySQL deve ser iniciado pelo
**DBngin**. O projeto usa a base **`TCC`** em `127.0.0.1:3306`, com o usuário
`root`, conforme o arquivo `.env`.

Antes de migrar, inicie o serviço MySQL no DBngin e crie a base `TCC` pelo
HeidiSQL caso ela ainda não exista. Se o DBngin estiver usando outra porta ou
credenciais, ajuste `DB_PORT`, `DB_USERNAME` e `DB_PASSWORD` no `.env` para que
os dados sejam os mesmos usados na conexão do HeidiSQL.

### Rode as migrações
```bash
php artisan migrate
```

No Windows, também é possível executar `MIGRAR_BANCO.bat`; ele limpa o cache de
configuração e aplica as migrations exclusivamente no MySQL definido no `.env`.

### 2. Iniciar o servidor e abrir a página correta

No Windows, dentro da pasta `Site-de-Rpg-Parte-html`, execute:

```powershell
php artisan serve --host=0.0.0.0 --port=8000
```

Esse comando mantém o servidor ativo para outros computadores da mesma rede. Ele não deve abrir a Arena diretamente: a página inicial é acessada em `http://localhost:8000` e o usuário chega à Arena somente depois de escolher o perfil e entrar em uma sessão.

Para iniciar e abrir automaticamente a página inicial no computador servidor, dê duplo clique no arquivo `INICIAR_SERVIDOR_REDE.bat`.

> Mantenha a janela do terminal aberta enquanto o sistema estiver sendo usado. Para encerrar o servidor, pressione `Ctrl+C` nessa janela.

### 3. Descobrir o IP do computador servidor

No computador que está executando o comando, abra o PowerShell e execute:

```powershell
ipconfig
```

Procure o adaptador conectado à rede e copie o valor de **Endereço IPv4**, por exemplo `192.168.1.25`. Não use `127.0.0.1` ou `localhost` nos outros computadores, pois esses endereços apontam para o próprio computador de quem está acessando.

### 4. Acessar a partir de outro computador

1. Conecte todos os computadores à mesma rede Wi-Fi ou cabo de rede.
2. Deixe o servidor rodando no computador principal.
3. No outro computador, abra o navegador e digite:

```text
http://IP_DO_SERVIDOR:8000
```

Exemplo:

```text
http://192.168.1.25:8000
```

Todos devem começar pela página inicial. Depois, cada pessoa escolhe seu perfil, entra na mesma sessão e abre a Arena. Os jogadores aparecem na aba **Configurações > Sessão** automaticamente.

### 5. Se aparecer “não é possível acessar este site”

Verifique na ordem:

1. Confirme que o servidor está rodando e que a janela do `artisan serve` continua aberta.
2. No próprio computador servidor, teste `http://localhost:8000`.
3. Nos outros computadores, use o IPv4 correto com `:8000`, por exemplo `http://192.168.1.25:8000`.
4. Confirme que os computadores estão na mesma rede. Redes de visitante podem impedir a comunicação entre máquinas.
5. Quando o Windows Firewall perguntar, permita o PHP nas redes **Privada**. Se a pergunta não aparecer, abra “Firewall e proteção de rede”, permita o aplicativo PHP na rede privada ou crie uma regra de entrada TCP para a porta `8000`.
6. Teste temporariamente outra porta se necessário:

```powershell
php artisan serve --host=0.0.0.0 --port=8080
```

Nesse caso, os acessos deverão usar `http://IP_DO_SERVIDOR:8080`.

### Execução somente no próprio computador

Use uma destas opções quando não precisar compartilhar com outros computadores:

```bash
php artisan serve
```

```bash
php -S localhost:8020 -t public
```

### 6 (Opcional) Configurar Exportação de PDF

O projeto utiliza **Spatie Browsershot** para gerar PDFs de alta qualidade das fichas.

**Requisitos:**
- Node.js (versão 14 ou superior)
- Puppeteer

**Instalação:**

```bash
# Instalar Node.js (se ainda não tiver)
# Baixe em: https://nodejs.org/

# Instalar Puppeteer globalmente
npm install -g puppeteer

# Ou instalar localmente no projeto
npm install puppeteer
```

**Verificar instalação:**
```bash
node --version
npm --version
```

**Como usar:**
1. Acesse qualquer entidade (criatura, personagem, etc.) na biblioteca
2. Clique em "Visualizar"
3. Clique no botão "Exportar PDF"
4. O arquivo será baixado automaticamente

---

## ⚙️ Tecnologias Utilizadas

* Laravel
* PHP
* Laravel Herd
* HTML
* CSS
* JavaScript

---


## 📁 Estrutura de Diretórios (Atual)

```text
Arquitetura do Projeto/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── AbaChatController.php
│   │       ├── BibliotecaController.php
│   │       ├── CenarioController.php
│   │       ├── Controller.php
│   │       ├── CriaturaController.php
│   │       ├── EquipamentoController.php
│   │       ├── ExportSeederController.php
│   │       ├── HabilidadeController.php
│   │       ├── MagiaController.php
│   │       ├── MapController.php
│   │       ├── PaginasController.php
│   │       ├── PerfilController.php
│   │       ├── PersonagemController.php
│   │       ├── SeederExecController.php
│   │       └── SimuladorController.php
│   ├── Models/
│   │   ├── Cenario.php
│   │   ├── ChatMessage.php
│   │   ├── Criatura.php
│   │   ├── Equipamento.php
│   │   ├── Habilidade.php
│   │   ├── Magia.php
│   │   ├── Personagem.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── database/
│   ├── factories/
│   │   └── UserFactory.php
│   ├── migrations/
│   │   ├── 2025_07_01_215017_create_equipamentos_table.php
│   │   ├── 2025_07_01_215035_create_criaturas_table.php
│   │   ├── 2025_07_01_215111_create_personagens_table.php
│   │   ├── 2025_07_01_221812_create_cenarios_table.php
│   │   ├── 2025_07_01_221838_create_magias_table.php
│   │   ├── 2025_07_01_221915_create_habilidades_table.php
│   │   └── 2026_01_31_000000_create_chat_messages_table.php
│   └── seeders/
├── public/
│   ├── css/
│   │   ├── formulario/
│   │   │   ├── layout_mestre_formulario_create.css
│   │   │   ├── layout_mestre_formulario_edit.css
│   │   │   ├── layout_mestre_formulario_list.css
│   │   │   ├── layout_mestre_formulario_show.css
│   │   │   ├── painel_acoes_simples.css
│   │   │   ├── painel_acoes.css
│   │   │   ├── painel_bestiario_extras.css
│   │   │   ├── painel_bestiario.css
│   │   │   ├── painel_contexto.css
│   │   │   ├── painel_formulario_create.css
│   │   │   ├── painel_formulario_edit.css
│   │   │   ├── painel_formulario_list.css
│   │   │   ├── painel_formulario_pdf.css
│   │   │   ├── painel_formulario_show.css
│   │   │   ├── painel_menu.css
│   │   │   └── painel_reference.css
│   │   ├── pagina de biblioteca/
│   │   │   ├── card_compacto.css
│   │   │   ├── card_lista.css
│   │   │   ├── cards_base.css
│   │   │   ├── layout_biblioteca.css
│   │   │   ├── menu.css
│   │   │   ├── painel_resumo.css
│   │   ├── pagina de info/
│   │   │   └── pagina_informacao.css
│   │   ├── pagina de login/
│   │   │   └── pagina_login.css
│   │   ├── pagina de modosimulador/
│   │   │   └── pagina_modosimulador.css
│   │   ├── pagina de opçoes/
│   │   │   └── pagina_opcoes.css
│   │   ├── pagina de perfil/
│   │   │   └── pagina_perfil.css
│   │   └── pagina de simulador/
│   │       ├── components/
│   │       │   ├── chat-message-card.css
│   │       │   └── user-avatar-card.css
│   │       ├── modules/
│   │       │   ├── aba-chat.css
│   │       │   ├── aba-config.css
│   │       │   ├── aba-ficha.css
│   │       │   ├── aba-mapa.css
│   │       │   └── aba-music.css
│   │       ├── pages/
│   │       │   ├── character-sheet.css
│   │       ├── panels/
│   │       │   ├── Painel-Iniciativa.css
│   │       │   ├── Painel-Interação.css
│   │       │   ├── Painel-Mapa.css
│   │       ├── responsive/
│   │       │   ├── scale-large.css
│   │       │   ├── scale-medium.css
│   │       │   ├── scale-small.css
│   │       │   ├── scale-xlarge.css
│   │       └── layout_mestre_simulador.css
│   ├── js/
│   │   ├── pagina de biblioteca/
│   │   │   ├── menu.js
│   │   │   ├── painel_resumo.js
│   │   │   ├── view-mode.js
│   │   ├── pagina de formulario/
│   │   │   ├── imagem-toggle.js
│   │   │   ├── modal_acoes.js
│   │   │   ├── painel_acoes.js
│   │   │   ├── painel_reference.js
│   │   │   ├── set-base.js
│   │   ├── pagina de info/
│   │   │   ├── pagina_informacao.js
│       └── pagina de simulador/
│           ├── mapa/
│           │   ├── input-core.js
│           │   ├── map-core.js
│           │   ├── mapa.js
│           │   ├── timeline.js
│           │   └── token-core.js
│           └── modules/
│               ├── aba_chat.js
│               ├── aba_config.js
│               ├── aba_fichas.js
│               ├── aba_mapas.js
│               ├── aba_musicas.js
│   │   │   ├── css-loader.js
│   │   │   ├── ficha.js
│   │   │   ├── iniciativa.js
│   │   │   ├── interacoes.js
│   │   │   ├── scale-by-screen.js
│   │   │   ├── scale-fix.js
├── resources/
│   ├── css/
│   │   └── app.css
│   ├── js/
│   │   ├── app.js
│   │   └── bootstrap.js
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── simulador.blade.php
│       ├── pagina de biblioteca/
│       │   ├── index.blade.php
│       │   └── partes/
│       │       ├── cards.blade.php
│       │       ├── menu.blade.php
│       │       └── resumo.blade.php
│       ├── pagina de form create/
│       │   ├── cenario/
│       │       ├── painel-form-create.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-create.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-create.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-create.blade.php
│       │   ├── magia/
│       │       ├── painel-form-create.blade.php
│       │   └── personagem/
│       │       ├── painel-form-create.blade.php
│       │   ├── index.blade.php
│       ├── pagina de form edit/
│       │   ├── cenario/
│       │       ├── painel-form-edit.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-edit.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-edit.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-edit.blade.php
│       │   ├── magia/
│       │       ├── painel-form-edit.blade.php
│       │   └── personagem/
│       │       ├── painel-form-edit.blade.php
│       │   ├── index.blade.php
│       ├── pagina de form list/
│       │   ├── cenario/
│       │       ├── painel-form-list.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-list.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-list.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-list.blade.php
│       │   ├── magia/
│       │       ├── painel-form-list.blade.php
│       │   └── personagem/
│       │       ├── painel-form-list.blade.php
│       │   ├── index.blade.php
│       ├── pagina de form pdf/
│       │   ├── cenario/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── magia/
│       │       ├── painel-form-pdf.blade.php
│       │   └── personagem/
│       │       ├── painel-form-pdf.blade.php
│       │   ├── index.blade.php
│       ├── pagina de form show/
│       │   ├── cenario/
│       │       ├── painel-form-show.blade.php
│       │   ├── criatura/
│       │       ├── painel-form-show.blade.php
│       │   ├── equipamento/
│       │       ├── painel-form-show.blade.php
│       │   ├── habilidade/
│       │       ├── painel-form-show.blade.php
│       │   ├── magia/
│       │       ├── painel-form-show.blade.php
│       │   └── personagem/
│       │       ├── painel-form-show.blade.php
│       │   ├── index.blade.php
│       ├── pagina de info/
│       │   └── index.blade.php
│       ├── pagina de modosimulador/
│       │   └── index.blade.php
│       ├── pagina de opcoes/
│       │   └── index.blade.php
│       ├── pagina de perfil/
│       │   └── index.blade.php
│       └── pagina de simulador/
│           ├── chat/
│           │   └── card-ficha.blade.php
│           ├── includes/
│           │   └── Interacoes/
│           │       ├── _abas.blade.php
│           │       ├── _chat.blade.php
│           │       ├── _config.blade.php
│           │       ├── _fichas.blade.php
│           │       ├── _mapas.blade.php
│           │       └── _musicas.blade.php
│           │   └── mapa/
│           │       ├── _timeline.blade.php
│           │   └── Totens/
│           │       ├── Totens.blade.php
│           │   └── CardAvatar.blade.php
│           │   └── Ficha.blade.php
│           │   └── Iniciativa.blade.php
│           │   └── Interacoes.blade.php
│           ├── Map.blade.php
│           │   └── Map.blade.php
│           ├── index.blade.php
│       └── sidebar/
│           └── painel-acoes.blade.php
│           └── painel-bestiario.blade.php
│           └── painel-contexto.blade.php
│           └── painel-menu.blade.php
│           └── painel-reference.blade.php
└── routes/
    └── console.php
    ├── web.php

```

---

## ✍️ Autoria

**Autor:** Frost Salazar

```
