# Ajustes da ficha pessoal

- Removido o aviso permanente “Ficha conectada à sessão”, inclusive o texto inicial que aparecia antes da atualização automática.
- Mensagens de erro, orientação para escolher personagem e confirmação de salvamento continuam funcionando quando necessárias.
- O gráfico mantém os atributos na ordem FOR, DES, CON, INT, SAB e CAR, com o valor correspondente abaixo da sigla.
- Números da escala sem fundo branco, com contraste adequado nos temas claro e escuro. O número no extremo superior da escala é omitido para não se sobrepor ao marcador; o valor do atributo permanece visível junto à sigla.
- Rótulos com espaçamento próprio, altura de 320px e atualização de cores ao trocar o tema.
- Atualizações da ficha também atualizam os rótulos, valores e nome do personagem no gráfico. Valores acima de 20 ajustam a escala; atributos ausentes aparecem como “—”.

## Aplicação
Extraia o ZIP sobre a versão anterior, preservando seu `.env`. Esta etapa não adiciona migrações. Se a versão com as salas por ID já está funcionando, basta executar:

```bash
php artisan optimize:clear
```

Atualize o navegador com Ctrl+F5.

Arquivos alterados nesta etapa:
```text
public/js/pagina de simulador/painel-iniciativa/ficha_pessoal.js
public/css/pagina de simulador/painel-iniciativa/ficha_pessoal_sessao.css
resources/views/pagina de simulador/painel-iniciativa/ficha-pessoal.blade.php
```

## Validação
- 6 testes Laravel da ficha pessoal aprovados, com 82 verificações.
- Sintaxe JavaScript validada.
- Gráfico renderizado com Chart.js em larguras de 850px e 260px, nos temas claro e escuro; associação dos seis atributos, limites dos rótulos, atualização de ficha, atributo ausente e valor acima de 20 conferidos.
- Página renderizada pelo Blade e verificada em Chromium nas larguras de tela de 1600px e 390px, incluindo ausência do aviso, rótulos sem cortes e troca de tema, sem erros JavaScript. A validação visual utilizou dados de demonstração somente no ambiente temporário de teste; os arquivos do projeto continuam usando os dados reais da ficha.
