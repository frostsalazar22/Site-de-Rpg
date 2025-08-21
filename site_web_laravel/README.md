# 🌟 Projeto Site de RPG - Enciclopédia Interativa

Este é um site privado de RPG desenvolvido com **Laravel** e **XAMPP**, com o objetivo de funcionar como um guia interativo para campanhas e sessões. Nele, os usuários podem **criar, visualizar, editar e excluir** diversos tipos de elementos do mundo de RPG.

📄 [Parte Teórica do Projeto (Google Docs)](https://docs.google.com/document/d/1E-8c-KsfJjHO_dufxeVh4K3JEJkoXMRokEeYSCTLty8/edit?usp=sharing)

---

## 📌 Funcionalidades Principais

O site suporta os seguintes tipos de registros:

- 🐉 **Criaturas**
- 🗡️ **Equipamentos**
- 🧙‍♂️ **Personagens**
- ✨ **Magias**
- 🎯 **Habilidades**
- 🌍 **Cenários**

Para **cada tipo de conteúdo**, o usuário pode:

- ✅ Criar um novo item  
- ✅ Visualizar informações detalhadas ao clicar no card  
- ✅ Editar os dados existentes  
- ✅ Deletar da tabela o item  

---

## 💾 Funcionalidade Extra: Exportação e Importação de Dados

O sistema possui uma funcionalidade para **salvar todos os dados de Criaturas, Equipamentos e Personagens** em um único arquivo **Seeder**, facilitando backup e portabilidade.





## 🚀 Como rodar o projeto localmente

Caso você tenha acabado de clonar este repositório, siga os passos abaixo para configurar o ambiente:

### 1️⃣ Instale as dependências do PHP
composer install
### 2️⃣ Instale as dependências de front-end (se houver)
npm install
### 3️⃣ Configure o arquivo `.env`
Copie o arquivo de exemplo e edite as informações do banco de dados conforme necessário:
cp .env.example .env
### 4️⃣ Gere a chave da aplicação
php artisan key:generate
### 5️⃣ Execute as migrações para criar as tabelas no banco
php artisan migrate
### 6️⃣ Inicie o servidor local
php artisan serve






### ✅ Como salvar os dados atuais

Um botão no site gera automaticamente um seeder com todos os registros, localizado em:

```

database/seeders/GuiaRPGSeeder.php

````

### 🔄 Como restaurar os dados usando o seeder

Caso as tabelas sejam apagadas ou o sistema precise ser reiniciado, basta executar o comando abaixo:

```bash
php artisan db:seed --class=GuiaRPGSeeder
````

---

## ⚙️ Tecnologias Utilizadas

* Laravel
* XAMPP
* HTML
* CSS

---

## 📑 Estrutura de Páginas (HTML/CSS)

Novas páginas desenvolvidas em **HTML e CSS**, já estilizadas e com informações, porém ainda **sem integração funcional**:

* ℹ️ **Página de Informações** *(beta – estilização inicial e informações básicas)*
* 🔐 **Página de Login** *(beta – estilização inicial e informações básicas)*
* 📝 **Página de Registro** *(beta – estilização inicial e informações básicas)*
* ⚙️ **Página de Opções** *(beta – estilização inicial e informações básicas)*
* 🎮 **Página de Simulação/Partida** *(beta – estilização inicial e informações básicas)*
* 🎮 **Página de Biblioteca** *(funcional)*
* 👤 **Página de Perfil** *(beta – estilização inicial e informações básicas)*

Protótipos desenvolvidos offline durante pausa de commits:

* 7 modelos adicionais de páginas (em estudo)
* 2 modelos de **cards para a página de biblioteca**

---

## 🚧 Status do Projeto

### Backend (Laravel/XAMPP)

* ✅ **Criaturas**
* ✅ **Equipamentos**
* ✅ **Personagens**
* ✅ **Magias**
* ✅ **Habilidades**
* ✅ **Cenários**

  * CRUD completo
  * Exportação/importação via Seeder

### Frontend (HTML/CSS)

* 🚧 Informações  *(beta, em andamento)*
* 🚧 Login  *(beta, em andamento)*
* 🚧 Registro  *(beta, em andamento)*
* 🚧 Opções  *(beta, em andamento)*
* 🚧 Simulação/Partida *(beta, em andamento)*
* 🚧 Biblioteca  *(Funcional)*
* 🚧 Perfil *(beta, em andamento)*

---

## 📁 Estrutura de Diretórios (Atual)

```
seu-projeto/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── CenarioController.php
│   │       ├── Controller.php
│   │       ├── CriaturaController.php
│   │       ├── EquipamentoController.php
│   │       ├── ExportSeederController.php
│   │       ├── HabilidadeController.php
│   │       ├── HomeController.php
│   │       ├── MagiaController.php
│   │       ├── PlayerController.php
│   │       ├── SeederExecController.php
│   │       ├── SidebarDireitaController.php
│   └── Models/
│       └── Cenario.php
│       ├── Criatura.php
│       ├── Equipamento.php
│       ├── Habilidade.php
│       ├── Magia.php
│       ├── Player.php
├── database/
│   ├── migrations/
│   │   ├── xxxx_xx_xx_xxxxxx_create_criaturas_table.php
│   │   ├── xxxx_xx_xx_xxxxxx_create_equipamentos_table.php
│   │   ├── xxxx_xx_xx_xxxxxx_create_players_table.php
│   │   ├── xxxx_xx_xx_xxxxxx_create_magias_table.php
│   │   ├── xxxx_xx_xx_xxxxxx_create_habilidades_table.php
│   │   └── xxxx_xx_xx_xxxxxx_create_cenarios_table.php
│   └── seeders/
│       └── GuiaRPGSeeder.php
├── public/
│   └── css/
│       ├── buttons.css
│       ├── ficha.create.css
│       ├── ficha.view.css
│       ├── home.css
│       ├── sidebar-direita.css
│       ├── sidebar-esquerda.css
│   └── js/
│       └── home.js
├── resources/
│   └── views/
│       └── cenarios/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
│       └── criaturas/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
│       └── equipamentos/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
│       └── habilidades/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
│       └── layouts/
│           └── app.blade.php
│       └── magias/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
│       └── players/
│           ├── index.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── show.blade.php
│       └── sidebar/
│           ├── right.blade.php
│       ├── home.blade.php
├── routes/
│   └── web.php
```

---

## 🛠️ Manutenção de Arquivos

Para que as imagens enviadas fiquem visíveis nas views, execute:

```bash
php artisan storage:link
```

---

## ✍️ Autoria

**Autor:** Frost Salazar

```
