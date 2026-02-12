# 🛠️ Guia de Solução de Problemas - Exportação PDF

Este guia ajuda a resolver problemas comuns com a exportação de PDF no projeto.

## 📋 Requisitos

- **Node.js** (versão 14 ou superior)
- **Puppeteer** (gerenciador de Chrome headless)
- **Spatie Browsershot** (já instalado via Composer)

---

## ✅ Verificação Rápida

Execute os seguintes comandos para verificar se tudo está instalado:

```bash
# Verificar Node.js
node --version

# Verificar npm
npm --version

# Verificar Puppeteer
npm list -g puppeteer
```

---

## 🔧 Instalação do Node.js

### Windows

1. Baixe o instalador em: https://nodejs.org/
2. Execute o instalador e siga as instruções
3. Reinicie o terminal/prompt de comando
4. Verifique: `node --version`

### Usando Chocolatey (Windows)

```powershell
choco install nodejs
```

---

## 🔧 Instalação do Puppeteer

### Instalação Global (Recomendado)

```bash
npm install -g puppeteer
```

### Instalação Local no Projeto

```bash
cd c:\Users\henri\Desktop\RPG_TCC
npm install puppeteer
```

---

## ⚠️ Problemas Comuns

### 1. Erro: "Could not find Chrome"

**Solução:**

```bash
# Reinstalar Puppeteer com o Chrome
npm install puppeteer --unsafe-perm=true
```

### 2. Erro: "Timeout exceeded"

**Causa:** O tempo de geração do PDF excedeu o limite.

**Solução:** Aumentar o timeout no PdfController.php:

```php
'timeout' => 120, // Aumentar para 120 segundos
```

### 3. Erro: "Permission denied"

**No Windows (PowerShell como Administrador):**

```powershell
Set-ExecutionPolicy -Scope CurrentUser -ExecutionPolicy RemoteSigned
```

### 4. Erro: "Class Browsershot not found"

**Solução:**

```bash
# Limpar cache do Composer
composer dump-autoload

# Reinstalar dependências
composer install
```

### 5. PDF gerado está em branco ou sem estilos

**Possíveis causas:**

- CSS não está sendo carregado
- Caminho do arquivo CSS incorreto
- Imagens não carregadas

**Solução:**

1. Verificar se os arquivos CSS existem em `public/css/pdf/`
2. Use a rota de preview para debugar: `/pdf/preview/criatura/{id}`
3. Verifique o console do navegador para erros

---

## 🧪 Como Testar

### 1. Testar Preview HTML (sem gerar PDF)

Acesse no navegador:
```
http://127.0.0.1:8000/pdf/preview/criatura/1
```

Se o HTML renderizar corretamente, o problema está na geração do PDF.

### 2. Testar Geração de PDF

Acesse no navegador:
```
http://127.0.0.1:8000/criaturas/1/exportar-pdf
```

O download deve iniciar automaticamente.

---

## 📝 Logs e Debug

### Habilitar logs no Laravel

No arquivo `.env`:

```env
APP_DEBUG=true
LOG_CHANNEL=stack
LOG_LEVEL=debug
```

### Ver logs em tempo real

```bash
php artisan pail
```

Ou visualize diretamente:
```
storage/logs/laravel.log
```

---

## 🚀 Alternativa: Usar DomPDF (Fallback)

Se o Browsershot não funcionar, você pode usar o DomPDF como alternativa:

### Instalar DomPDF

```bash
composer require barryvdh/laravel-dompdf
```

### Atualizar PdfController.php

```php
use Barryvdh\DomPDF\Facade\Pdf;

protected function generatePdf(string $view, array $data, ?array $configOverrides = null)
{
    $pdf = Pdf::loadView($view, $data)
        ->setPaper('A4', 'portrait');
    
    return $pdf;
}

// Nos métodos de exportação:
return $pdf->download('ficha.pdf');
```

**Nota:** DomPDF tem limitações de CSS e pode não renderizar estilos complexos.

---

## 📞 Suporte Adicional

Se os problemas persistirem:

1. Verifique a documentação oficial do Browsershot: https://github.com/spatie/browsershot
2. Verifique a documentação do Puppeteer: https://pptr.dev/
3. Revise os logs do Laravel em `storage/logs/`

---

## ✨ Checklist Final

- [ ] Node.js instalado (`node --version`)
- [ ] npm instalado (`npm --version`)
- [ ] Puppeteer instalado globalmente ou localmente
- [ ] Composer autoload atualizado (`composer dump-autoload`)
- [ ] Rotas de PDF registradas em `routes/web.php`
- [ ] Views de PDF existem em `resources/views/pdf/`
- [ ] CSS existe em `public/css/pdf/`
- [ ] Preview HTML funciona
- [ ] Exportação PDF funciona

Se todos os itens estiverem marcados, a exportação de PDF deve funcionar! ✅
