# 🧪 Guia de Teste - Exportação PDF

## ✅ Correções Aplicadas

1. **PdfController.php atualizado** com:
   - `waitUntilNetworkIdle()` - aguarda carregamento completo
   - `emulateMedia('print')` - simula modo de impressão
   - `setOption('printBackground', true)` - força impressão de fundos
   - Argumentos adicionais do Chrome para melhor renderização

2. **CSS atualizado** em todos os arquivos (criatura, cenário, equipamento, habilidade, magia, personagem):
   - `-webkit-print-color-adjust: exact` - força cores exatas no PDF
   - `print-color-adjust: exact` - padrão CSS para controle de cores
   - Fontes do sistema com fallbacks seguros
   - Anti-aliasing melhorado

## 🚀 Como Testar

### Passo 1: Iniciar o Servidor

```bash
php artisan serve
```

### Passo 2: Testar Preview HTML (sem PDF)

Acesse no navegador (substitua {id} por um ID válido da sua base de dados):

```
http://127.0.0.1:8000/pdf/preview/criatura/1
http://127.0.0.1:8000/pdf/preview/personagem/1
http://127.0.0.1:8000/pdf/preview/equipamento/1
```

**O que verificar:**
- ✅ Cores de fundo aparecem (fundos escuros: #1a1a1a, #222, #1e1e1e)
- ✅ Bordas coloridas aparecem (#4a647c, #c9a961)
- ✅ Textos estão legíveis
- ✅ Imagens carregam corretamente
- ✅ Layout está organizado

**Se o preview HTML estiver correto**, o problema é na geração do PDF.  
**Se o preview HTML estiver com problemas**, o problema está no CSS ou nos dados.

### Passo 3: Testar Geração de PDF

Acesse no navegador ou clique no botão "Exportar PDF":

```
http://127.0.0.1:8000/criaturas/1/exportar-pdf
http://127.0.0.1:8000/personagens/1/exportar-pdf
```

O download deve iniciar automaticamente.

**O que verificar no PDF:**
- ✅ Cores de fundo renderizadas (fundos escuros)
- ✅ Bordas e divisores visíveis
- ✅ Textos bem formatados
- ✅ Imagens aparecem
- ✅ Atributos (FOR, DES, CON, etc.) estilizados
- ✅ Seções organizadas com títulos coloridos

### Passo 4: Comparar Preview vs PDF

Se o **preview HTML** estiver perfeito mas o **PDF não**:

1. Verifique se o Puppeteer está instalado:
   ```bash
   npm list puppeteer
   ```

2. Reinstale se necessário:
   ```bash
   npm install puppeteer
   ```

3. Aumente o timeout se o PDF demorar muito:
   - Edite `PdfController.php`
   - Altere `'timeout' => 60` para `'timeout' => 120`

## 🐛 Problemas Comuns

### PDF em branco ou sem estilos

**Solução 1:** Limpar cache do navegador
```bash
php artisan cache:clear
php artisan view:clear
```

**Solução 2:** Verificar logs
```bash
php artisan pail
# ou
tail -f storage/logs/laravel.log
```

### Cores não aparecem no PDF

As correções já incluem:
- `print-color-adjust: exact` em todos os elementos com background
- `showBackground()` no Browsershot
- `setOption('printBackground', true)`

Se ainda não funcionar, teste pelo preview primeiro.

### Imagens não carregam

Verifique se:
1. A imagem existe em `storage/app/public/`
2. O método `resolveImage()` está funcionando
3. Use o preview para debug: veja a imagem no preview HTML

### Timeout Error

**Aumente o timeout:**
```php
// Em PdfController.php, na configuração defaultConfig
'timeout' => 120, // ou 180
```

## ✨ Checklist de Validação

Teste com pelo menos um de cada entidade:

- [ ] Criatura: PDF gerado com cores e estilos
- [ ] Cenário: PDF gerado com cores e estilos
- [ ] Equipamento: PDF gerado com cores e estilos
- [ ] Habilidade: PDF gerado com cores e estilos
- [ ] Magia: PDF gerado com cores e estilos
- [ ] Personagem: PDF gerado com cores e estilos

### Elementos Específicos para Verificar

- [ ] Fundo da página (#1a1a1a)
- [ ] Cabeçalho com borda inferior
- [ ] Stats grid com fundos (#222)
- [ ] Bordas azul-acinzentado (#4a647c)
- [ ] Atributos (FOR, DES, etc.) com fundo e cor dourada (#c9a961)
- [ ] Blocos de conteúdo com fundo (#1e1e1e)
- [ ] Títulos das seções em dourado
- [ ] Imagens renderizadas

## 📊 Exemplo de Saída Esperada

O PDF deve ter:
- **Fundo escuro** (#0f0f0f ou #1a1a1a)
- **Seções com fundos** levemente mais claros (#1e1e1e, #222)
- **Bordas coloridas** em azul-acinzentado ou dourado
- **Textos claros** (#d4d4d4, #e0e0e0, #ffffff)
- **Destaques em dourado** (#c9a961) para números e títulos

## 🔍 Debug Avançado

Se precisar debugar mais a fundo:

### 1. Salvar HTML temporário

```php
// Adicione em generatePdf() antes de gerar o PDF
file_put_contents(storage_path('app/debug.html'), $html);
```

Depois abra `storage/app/debug.html` no navegador.

### 2. Testar Browsershot diretamente

```php
Route::get('/test-pdf', function() {
    $html = '<html><body style="background: #000; color: #fff; -webkit-print-color-adjust: exact;"><h1>Teste</h1></body></html>';
    
    $pdf = \Spatie\Browsershot\Browsershot::html($html)
        ->showBackground()
        ->setOption('printBackground', true)
        ->pdf();
    
    return response($pdf, 200, ['Content-Type' => 'application/pdf']);
});
```

Acesse `/test-pdf` e veja se o fundo preto aparece.

## ✅ Se Tudo Funcionar

Você terá PDFs com:
- Design escuro elegante
- Cores bem definidas
- Layout profissional
- Todas as informações visíveis
- Boa legibilidade

## 📞 Próximos Passos

Se encontrar algum problema específico:
1. Anote qual elemento não está renderizando
2. Verifique o preview HTML
3. Compare com o PDF gerado
4. Verifique os logs do Laravel
5. Teste com dados diferentes (outra criatura/personagem)
