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
const entityFieldsets = document.querySelectorAll('[data-entity]');
const entityFieldsOld = document.querySelectorAll('[data-entity]');

function updateEntityFields() {
    const selectedEntity = entitySelect.value;

    // Mostrar/esconder fieldsets
    document.querySelectorAll('fieldset[data-entity]').forEach(fieldset => {
        fieldset.style.display = fieldset.dataset.entity === selectedEntity ? 'block' : 'none';
    });

    // Mostrar/esconder campos individuais (compatibilidade com versão anterior)
    entityFieldsOld.forEach(field => {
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
   GERAR FICHA RÁPIDA (TEXTO)
===================================== */

const btnGerarFicha = document.getElementById('btnGerarFicha');
if (btnGerarFicha) {
    btnGerarFicha.addEventListener('click', () => {
        const descricao = document.getElementById('descricaoRapida').value;
        const tipoEntidade = entitySelect.value;

        if (!descricao.trim()) {
            alert('Por favor, descreva a entidade');
            return;
        }

        const palavras = descricao.split(' ');
        const nome = palavras.slice(0, 3).join(' ');

        document.getElementById('previewNome').textContent = nome;
        document.getElementById('previewTipo').textContent = tipoEntidade.charAt(0).toUpperCase() + tipoEntidade.slice(1);
        document.getElementById('previewDescricao').textContent = descricao;
    });
}


/* =====================================
   EXPORTAR FICHA MANUAL
===================================== */

const btnExportar = document.getElementById('btnExportar');
if (btnExportar) {
    btnExportar.addEventListener('click', async () => {
        const form = document.getElementById('formFicha');
        const formData = new FormData(form);
        
        const nome = document.getElementById('nome').value;
        if (!nome.trim()) {
            alert('Por favor, insira um nome para a ficha');
            return;
        }

        formData.append('entityType', entitySelect.value);

        try {
            const response = await fetch('{{ route("fichaoffline.export") }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || ''
                }
            });

            if (!response.ok) {
                const errorData = await response.json();
                throw new Error(errorData.mensagem || 'Erro ao exportar ficha');
            }

            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `ficha-${nome.replace(/\s+/g, '-').toLowerCase()}-${new Date().toISOString().split('T')[0]}.json`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            a.remove();

            alert('Ficha exportada com sucesso!');
        } catch (error) {
            console.error('Erro:', error);
            alert('Erro ao exportar a ficha: ' + error.message);
        }
    });
}


