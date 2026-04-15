@extends('layouts.app')

@section('title', 'Ficha Offline - Circuito RPG')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/ficha-offline/ficha-offline.css') }}">
@endsection

@section('content')

<!-- Botão principal -->
<div class="center">
    <button class="open-panel">Criar ficha offline (sem login)</button>
</div>

<!-- Painel -->
<div class="panel">

    <!-- BOTÃO VOLTAR -->
    <a href="{{ route('informacoes') }}" class="btn-voltar" aria-label="Voltar">
        ←
    </a>

    <h2>Criação de Ficha Offline</h2>

    <!-- Seletor de Entidade -->
    <label>Tipo de Ficha</label>
    <select id="entityType">
        <option value="criatura">Criatura</option>
        <option value="equipamento">Equipamento</option>
        <option value="personagem">Personagem</option>
        <option value="habilidade">Habilidade</option>
        <option value="magia">Magia</option>
        <option value="cenario">Cenário</option>
    </select>

    <!-- Abas -->
    <div class="tabs">
        <button class="tab active" data-tab="texto">Criação Rápida (Texto)</button>
        <button class="tab" data-tab="formulario">Criação Manual (Formulário)</button>
    </div>

    <!-- ===================== -->
    <!-- ABA 1 - TEXTO RÁPIDO -->
    <!-- ===================== -->
    <div class="tab-content active" id="texto">

        <label>Descreva a entidade</label>
        <textarea id="descricaoRapida" placeholder="Ex: Lobo de raio com pelagem de sombras..."></textarea>

        <button class="primary" type="button" id="btnGerarFicha">Gerar ficha básica</button>
        <button class="primary" type="button" id="btnExportarBasica" style="display: none; margin-top: 10px; background-color: #2a6b2a;">📥 Exportar ficha básica (.json)</button>

        <div class="preview">
            <h3>Prévia da Ficha</h3>

            <div class="field"><span>Nome:</span> <span id="previewNome">Exemplo</span></div>
            <div class="field"><span>Tipo:</span> <span id="previewTipo">Criatura</span></div>
            <div class="field"><span>Categoria:</span> <span id="previewCategoria">—</span></div>
            <div class="field"><span>Descrição:</span> <span id="previewDescricao">Texto informado pelo usuário</span></div>
            <div class="field"><span>Observações:</span> <span id="previewObservacoes">—</span></div>
        </div>
    </div>

    <!-- ========================== -->
    <!-- ABA 2 - FORMULÁRIO MANUAL -->
    <!-- ========================== -->
    <div class="tab-content" id="formulario">
        <form id="formFicha" class="form">
            <input type="hidden" name="_token" value="{{ csrf_token() }}">

            <!-- Campos comuns a TODOS -->
            <fieldset>
                <legend style="margin-bottom: 15px; font-weight: bold; color: #c9a85b;">📋 Informações Básicas</legend>
                <input type="text" id="nome" name="nome" placeholder="Nome *" required>
                <textarea id="descricao" name="descricao" placeholder="Descrição"></textarea>
            </fieldset>

            <!-- ===== CRIATURA ===== -->
            <fieldset data-entity="criatura" style="display: none;">
                <legend style="margin-bottom: 15px; font-weight: bold; color: #c9a85b;">🐉 Criatura</legend>
                <input type="text" name="tipo" placeholder="Tipo" data-entity="criatura">
                <input type="text" name="subtipo" placeholder="Subtipo" data-entity="criatura">
                <input type="text" name="alinhamento" placeholder="Alinhamento" data-entity="criatura">
                <input type="text" name="classe_desafio" placeholder="Classe de Desafio" data-entity="criatura">
                <input type="text" name="categoria_perigo" placeholder="Categoria de Perigo" data-entity="criatura">
                
                <input type="text" name="tamanho" placeholder="Tamanho" data-entity="criatura">
                <input type="text" name="velocidade" placeholder="Velocidade" data-entity="criatura">
                <input type="text" name="peso_altura" placeholder="Peso/Altura" data-entity="criatura">
                <input type="text" name="pontos_vida" placeholder="Pontos de Vida" data-entity="criatura">
                <input type="text" name="classe_armadura" placeholder="Classe de Armadura" data-entity="criatura">
                <textarea name="aparencia" placeholder="Aparência" data-entity="criatura"></textarea>
                
                <input type="number" name="for" placeholder="Força" min="1" max="20" data-entity="criatura">
                <input type="number" name="des" placeholder="Destreza" min="1" max="20" data-entity="criatura">
                <input type="number" name="con" placeholder="Constituição" min="1" max="20" data-entity="criatura">
                <input type="number" name="int" placeholder="Inteligência" min="1" max="20" data-entity="criatura">
                <input type="number" name="sab" placeholder="Sabedoria" min="1" max="20" data-entity="criatura">
                <input type="number" name="car" placeholder="Carisma" min="1" max="20" data-entity="criatura">
                
                <textarea name="resistencias" placeholder="Resistências" data-entity="criatura"></textarea>
                <textarea name="ataques_comuns" placeholder="Ataques Comuns" data-entity="criatura"></textarea>
            </fieldset>

            <!-- ===== EQUIPAMENTO ===== -->
            <fieldset data-entity="equipamento" style="display: none;">
                <legend style="margin-bottom: 15px; font-weight: bold; color: #c9a85b;">⚔️ Equipamento</legend>
                <input type="text" name="categoria" placeholder="Categoria" data-entity="equipamento">
                <input type="text" name="tipo_uso" placeholder="Tipo de Uso" data-entity="equipamento">
                <input type="text" name="raridade" placeholder="Raridade" data-entity="equipamento">
                <input type="text" name="bonus" placeholder="Bônus" data-entity="equipamento">
                <input type="number" name="peso" placeholder="Peso" step="0.1" data-entity="equipamento">
                <textarea name="historia" placeholder="História do Item" data-entity="equipamento"></textarea>
                <textarea name="habilidades_ativas" placeholder="Habilidades Ativas" data-entity="equipamento"></textarea>
                <input type="number" name="preco" placeholder="Preço" step="0.01" data-entity="equipamento">
            </fieldset>

            <!-- ===== PERSONAGEM ===== -->
            <fieldset data-entity="personagem" style="display: none;">
                <legend style="margin-bottom: 15px; font-weight: bold; color: #c9a85b;">👤 Personagem</legend>
                <input type="text" name="raca" placeholder="Raça" data-entity="personagem">
                <input type="text" name="classe" placeholder="Classe" data-entity="personagem">
                <input type="text" name="subclasse" placeholder="Subclasse" data-entity="personagem">
                <input type="number" name="nivel" placeholder="Nível" min="1" max="20" data-entity="personagem">
                <input type="text" name="alinhamento" placeholder="Alinhamento" data-entity="personagem">
                
                <input type="number" name="forca" placeholder="Força" min="1" max="20" data-entity="personagem">
                <input type="number" name="destreza" placeholder="Destreza" min="1" max="20" data-entity="personagem">
                <input type="number" name="constituicao" placeholder="Constituição" min="1" max="20" data-entity="personagem">
                <input type="number" name="inteligencia" placeholder="Inteligência" min="1" max="20" data-entity="personagem">
                <input type="number" name="sabedoria" placeholder="Sabedoria" min="1" max="20" data-entity="personagem">
                <input type="number" name="carisma" placeholder="Carisma" min="1" max="20" data-entity="personagem">
                
                <input type="number" name="pontos_vida_max" placeholder="Pontos de Vida Máx" data-entity="personagem">
                <input type="text" name="aparencia" placeholder="Aparência Física" data-entity="personagem">
                <textarea name="background" placeholder="Background/Histórico" data-entity="personagem"></textarea>
                <textarea name="motivacoes" placeholder="Motivações" data-entity="personagem"></textarea>
            </fieldset>

            <!-- ===== HABILIDADE ===== -->
            <fieldset data-entity="habilidade" style="display: none;">
                <legend style="margin-bottom: 15px; font-weight: bold; color: #c9a85b;">✨ Habilidade</legend>
                <input type="text" name="tipo" placeholder="Tipo de Habilidade" data-entity="habilidade">
                <textarea name="descricao" placeholder="Descrição da Habilidade" data-entity="habilidade"></textarea>
                <input type="text" name="custo_ativacao" placeholder="Custo de Ativação" data-entity="habilidade">
                <input type="text" name="duracao" placeholder="Duração" data-entity="habilidade">
                <textarea name="interacoes" placeholder="Interações" data-entity="habilidade"></textarea>
            </fieldset>

            <!-- ===== MAGIA ===== -->
            <fieldset data-entity="magia" style="display: none;">
                <legend style="margin-bottom: 15px; font-weight: bold; color: #c9a85b;">🔮 Magia</legend>
                <input type="text" name="escola" placeholder="Escola de Magia" data-entity="magia">
                <input type="number" name="nivel" placeholder="Nível" min="0" max="9" data-entity="magia">
                <input type="text" name="acao_conjuracao" placeholder="Ação de Conjuração" data-entity="magia">
                <input type="text" name="custo_conjuracao" placeholder="Custo de Conjuração" data-entity="magia">
                <input type="text" name="verbal" placeholder="Verbal? (Sim/Não)" data-entity="magia">
                <input type="text" name="somatico" placeholder="Somático? (Sim/Não)" data-entity="magia">
                <textarea name="material" placeholder="Componentes Materiais" data-entity="magia"></textarea>
                <textarea name="efeito_principal" placeholder="Efeito Principal" data-entity="magia"></textarea>
                <input type="text" name="duracao" placeholder="Duração" data-entity="magia">
            </fieldset>

            <!-- ===== CENÁRIO ===== -->
            <fieldset data-entity="cenario" style="display: none;">
                <legend style="margin-bottom: 15px; font-weight: bold; color: #c9a85b;">🗺️ Cenário</legend>
                <input type="text" name="tipo" placeholder="Tipo de Cenário" data-entity="cenario">
                <input type="text" name="ambientacao" placeholder="Ambientação" data-entity="cenario">
                <input type="text" name="clima" placeholder="Clima" data-entity="cenario">
                <textarea name="descricao_fisica" placeholder="Descrição Física" data-entity="cenario"></textarea>
                <textarea name="racas_especies" placeholder="Raças/Espécies Nativas" data-entity="cenario"></textarea>
                <textarea name="sociedade" placeholder="Estrutura Social" data-entity="cenario"></textarea>
                <textarea name="locais_importantes" placeholder="Locais Importantes" data-entity="cenario"></textarea>
                <textarea name="eventos_importantes" placeholder="Eventos Importantes" data-entity="cenario"></textarea>
            </fieldset>

            <button class="primary" type="button" id="btnExportar">
                📥 Exportar ficha (.json)
            </button>
        </form>
    </div>

</div>

</div>

<style>
    .btn-voltar {
        position: fixed;
        top: 24px;
        left: 24px;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        color: #eaeaea;
        text-decoration: none;
        background: rgba(255, 255, 255, 0.03);
        border-radius: 50%;
        backdrop-filter: blur(6px);
        border: 1px solid rgba(255, 255, 255, 0.08);
        transition: background 0.3s ease, transform 0.2s ease;
        z-index: 1000;
    }

    .btn-voltar:hover {
        background: rgba(255, 255, 255, 0.08);
        transform: translateX(-2px);
    }

    fieldset {
        border: 1px solid rgba(255, 255, 255, 0.1);
        padding: 15px;
        margin-bottom: 20px;
        border-radius: 8px;
    }

    legend {
        padding: 0 8px;
    }
</style>

<script>
/* =====================================
   CONTROLE DAS ABAS
===================================== */

const tabs = document.querySelectorAll('.tab');
const contents = document.querySelectorAll('.tab-content');

tabs.forEach((tab, index) => {
    tab.addEventListener('click', () => {
        tabs.forEach(t => t.classList.remove('active'));
        contents.forEach(c => c.classList.remove('active'));

        tab.classList.add('active');
        contents[index].classList.add('active');
    });
});


/* =====================================
   CONTROLE DE ENTIDADES (SELECT)
===================================== */

const entitySelect = document.getElementById('entityType');

function updateEntityFields() {
    const selectedEntity = entitySelect.value;

    // Mostrar/esconder fieldsets
    document.querySelectorAll('fieldset[data-entity]').forEach(fieldset => {
        fieldset.style.display = fieldset.dataset.entity === selectedEntity ? 'block' : 'none';
    });

    // Mostrar/esconder campos individuais
    document.querySelectorAll('[data-entity]').forEach(field => {
        if (field.dataset.entity === selectedEntity) {
            field.style.display = 'block';
        } else {
            field.style.display = 'none';
        }
    });
}

updateEntityFields();
entitySelect.addEventListener('change', updateEntityFields);


/* =====================================
   GERAR FICHA RÁPIDA (TEXTO) - PARSER MELHORADO
  Heurísticas leves para extrair elementos, aparência, efeitos e ataques
===================================== */

let fichaBasicaAtual = null;

function parseDescription(text, entityType) {
    const original = (text || '').trim();
    const lower = original.toLowerCase();

    // Nome heurístico: trecho antes de vírgula ou primeiras 3 palavras
    let name = original.split(/[,.]/)[0].trim();
    if (!name) {
        name = original.split(/\s+/).slice(0, 3).join(' ').trim();
    }

    // Elementos/afinidades comuns
    const elementMap = {
        'gelo': 'gelo', 'ice': 'gelo',
        'raio': 'raio', 'eletricidade': 'raio', 'relampago': 'raio', 'lightning': 'raio',
        'fogo': 'fogo', 'fire': 'fogo',
        'agua': 'agua', 'água': 'agua', 'water': 'agua',
        'terra': 'terra', 'earth': 'terra',
        'vento': 'vento', 'wind': 'vento',
        'sombra': 'sombra', 'sombras': 'sombra',
        'luz': 'luz'
    };

    const elementos = [];
    for (const k in elementMap) {
        const re = new RegExp('\\b' + k + '\\b', 'i');
        if (re.test(lower) && elementos.indexOf(elementMap[k]) === -1) elementos.push(elementMap[k]);
    }

    // Aparência / cor
    const colorWords = ['branco','branca','preto','preta','vermelho','vermelha','azul','verde','amarelo','cinza','dourado','prateado','marrom'];
    let aparencia = null;
    for (const c of colorWords) {
        if (new RegExp('\\b' + c + '\\b', 'i').test(lower)) { aparencia = c; break; }
    }

    // Efeitos especiais
    const efeitos = [];
    if (/paral/i.test(lower)) efeitos.push('paralisia');
    if (/fa[ií]scas|faísca|faíscas|sparks?/i.test(lower)) efeitos.push('faíscas ao andar');
    if (/queim/i.test(lower) || /burn/i.test(lower)) efeitos.push('queimadura');
    if (/congel/i.test(lower) || /freez/i.test(lower)) efeitos.push('congelamento');

    // Ataques / gatilhos
    let ataques = null;
    const atk = lower.match(/(?:quando|ao) (?:ataca|atacar)[\s,:-]*(.+?)(?:[.,;]|$)/i);
    if (atk && atk[1]) ataques = atk[1].trim();

    // Movimento / gatilhos ao andar
    const moveMatch = lower.match(/(?:quando|ao) (?:caminha|andar|move)[\s,:-]*(.+?)(?:[.,;]|$)/i);
    if (moveMatch && moveMatch[1]) {
        efeitos.push('efeito ao mover: ' + moveMatch[1].trim());
    }

    // Fraquezas
    const fragilidades = [];
    const vuln = lower.match(/vulneravel a ([a-zçãéíóú\s]+)/i) || lower.match(/vulnerável a ([a-zçãéíóú\s]+)/i);
    if (vuln && vuln[1]) fragilidades.push(vuln[1].trim());
    const weak = lower.match(/fraco contra ([a-zçãéíóú\s]+)/i);
    if (weak && weak[1]) fragilidades.push(weak[1].trim());

    // Tags gerais
    const tags = [entityType];
    elementos.forEach(e => tags.push(e));
    efeitos.forEach(e => tags.push(e));

    return {
        nome: name || 'Sem nome',
        tipo_entidade: entityType,
        descricao: original,
        elementos: elementos,
        aparencia: aparencia,
        efeitos: efeitos,
        ataques: ataques,
        fragilidades: fragilidades,
        tags: Array.from(new Set(tags))
    };
}

const btnGerarFicha = document.getElementById('btnGerarFicha');
const btnExportarBasica = document.getElementById('btnExportarBasica');

if (btnGerarFicha) {
    btnGerarFicha.addEventListener('click', () => {
        const descricao = document.getElementById('descricaoRapida').value;
        const tipoEntidade = entitySelect.value;

        if (!descricao.trim()) {
            alert('Por favor, descreva a entidade');
            return;
        }

        const parsed = parseDescription(descricao, tipoEntidade);

        document.getElementById('previewNome').textContent = parsed.nome;
        document.getElementById('previewTipo').textContent = parsed.tipo_entidade.charAt(0).toUpperCase() + parsed.tipo_entidade.slice(1);
        document.getElementById('previewDescricao').textContent = parsed.descricao;

        // Mostrar resumo de elementos/efeitos na prévia, se houver
        const previewCategoria = document.getElementById('previewCategoria');
        const resumo = [];
        if (parsed.elementos && parsed.elementos.length) resumo.push(parsed.elementos.join(', '));
        if (parsed.aparencia) resumo.push(parsed.aparencia);
        if (parsed.efeitos && parsed.efeitos.length) resumo.push(parsed.efeitos.join(', '));
        if (resumo.length) previewCategoria.textContent = resumo.join(' • ');

        // Armazenar ficha completa para exportação
        fichaBasicaAtual = parsed;
        btnExportarBasica.style.display = 'inline-block';
    });
}

// Exportar ficha básica como JSON
if (btnExportarBasica) {
    btnExportarBasica.addEventListener('click', async () => {
        if (!fichaBasicaAtual) {
            alert('Por favor, gere uma ficha básica primeiro');
            return;
        }

        try {
            btnExportarBasica.disabled = true;
            btnExportarBasica.textContent = 'Exportando...';

            const fichaCompleta = Object.assign({}, fichaBasicaAtual, {
                exportado_em: new Date().toISOString().replace('T', ' ').split('.')[0],
                versao: '1.0',
                criado_por: 'ficha-offline-basica'
            });

            const jsonString = JSON.stringify(fichaCompleta, null, 2);
            const blob = new Blob([jsonString], { type: 'application/json; charset=utf-8' });

            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            const fileName = `ficha-${(fichaCompleta.nome || 'sem-nome').replace(/\s+/g, '-').toLowerCase()}-${new Date().toISOString().split('T')[0]}.json`;
            a.download = fileName;

            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            a.remove();

            alert('✓ Ficha exportada com sucesso!\nArquivo: ' + fileName);
        } catch (error) {
            console.error('Erro ao exportar:', error);
            alert('❌ Erro ao exportar a ficha:\n' + (error.message || error));
        } finally {
            btnExportarBasica.disabled = false;
            btnExportarBasica.textContent = '📥 Exportar ficha básica (.json)';
        }
    });
}


/* =====================================
   EXPORTAR FICHA MANUAL
===================================== */

const btnExportar = document.getElementById('btnExportar');
if (btnExportar) {
    btnExportar.addEventListener('click', async () => {
        const form = document.getElementById('formFicha');
        const nome = document.getElementById('nome').value;
        
        if (!nome.trim()) {
            alert('Por favor, insira um nome para a ficha');
            return;
        }

        const formData = new FormData(form);
        
        // Adicionar tipo de entidade
        formData.append('entityType', entitySelect.value);
        
        // Logging para debug
        console.log('Enviando dados para exportação:');
        console.log('- Nome:', nome);
        console.log('- Tipo de entidade:', entitySelect.value);
        console.log('- Campos enviados:', Array.from(formData.keys()));

        try {
            // Mostrar loading
            btnExportar.disabled = true;
            btnExportar.textContent = 'Exportando...';
            
            const exportUrl = '{{ route("fichaoffline.export") }}';
            console.log('URL de exportação:', exportUrl);
            
            const response = await fetch(exportUrl, {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                }
            });

            console.log('Status da resposta:', response.status);
            console.log('Content-Type:', response.headers.get('Content-Type'));

            if (!response.ok) {
                const errorText = await response.text();
                console.error('Resposta de erro:', errorText);
                
                try {
                    const errorData = JSON.parse(errorText);
                    throw new Error(errorData.mensagem || 'Erro na validação dos dados');
                } catch (e) {
                    throw new Error(`Erro ${response.status}: ${errorText.substring(0, 100)}`);
                }
            }

            const blob = await response.blob();
            console.log('Tamanho do arquivo:', blob.size, 'bytes');
            
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            const fileName = `ficha-${nome.replace(/\s+/g, '-').toLowerCase()}-${new Date().toISOString().split('T')[0]}.json`;
            a.download = fileName;
            
            console.log('Baixando arquivo:', fileName);
            
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            a.remove();

            alert('✓ Ficha exportada com sucesso!\nArquivo: ' + fileName);
        } catch (error) {
            console.error('Erro completo:', error);
            alert('❌ Erro ao exportar a ficha:\n' + error.message);
        } finally {
            btnExportar.disabled = false;
            btnExportar.textContent = 'Exportar ficha (.json)';
        }
    });
}
</script>

@endsection

