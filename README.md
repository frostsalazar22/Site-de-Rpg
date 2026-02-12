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

## 🚀 Como rodar o projeto localmente

Caso você tenha acabado de clonar este repositório, siga os passos abaixo para configurar o ambiente:

### 1 Instale as dependências do PHP
composer install

### 2 Configure o arquivo `.env`
Copie o arquivo de exemplo e edite as informações do banco de dados conforme necessário:
cp .env.example .env

### 3 Gere a chave da aplicação
php artisan key:generate

### 4 Execute as migrações para criar as tabelas no banco "tem que estar com o xammp ativo"
php artisan migrate

### 5 Inicie o servidor local
php artisan serve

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
* XAMPP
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
