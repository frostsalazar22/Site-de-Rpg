
<div id="sidebar-interativa" class="sidebar-right">
  <div class="sidebar-icons">
    <button onclick="openTab('chat')" data-tab="chat">💬</button>
    <button onclick="openTab('imagens')" data-tab="imagens">🖼️</button>
    <button onclick="openTab('personagens')" data-tab="personagens">📚</button>
    <button onclick="openTab('musicas')" data-tab="musicas">🎵</button>
    <button onclick="openTab('macros')" data-tab="macros">⚙️</button>
    <button onclick="openTab('config')" data-tab="config">🔧</button>
  </div>


  <div class="sidebar-content">
 
    {{-- Chat --}}
    <div id="chat" class="tab chat-tab">
      <h3 style="margin-bottom: 8px;">Chat</h3>

      <div id="chat-display">
        <p><strong>Frost:</strong> Bem-vindo ao chat!</p>
        <p><strong>Lility:</strong> Preparada para a missão?</p>
      </div>

      <div id="chat-input">
        <label for="nickname">Nickname:</label>
        <select id="nickname">
          <option>Frost</option>
          <option>Lility</option>
        </select>

        <textarea id="chat-message" placeholder="Digite sua mensagem..." rows="2"></textarea>
        <button onclick="enviarMensagem()">Enviar</button>
      </div>
    </div>


    {{-- Biblioteca de Imagens --}}
    <div id="imagens" class="tab" style="display: none;">
      <h3>Biblioteca de Imagens</h3>

      @isset($imagens)
        @foreach ($imagens as $categoria => $lista)
          <h4 style="margin-top: 15px;">{{ ucfirst($categoria) }}/</h4>
          <table style="width: 100%; border-collapse: collapse; margin-bottom: 10px;">
            <thead>
              <tr>
                <th style="text-align: left; padding: 8px;">Miniatura</th>
                <th style="text-align: left; padding: 8px;">Nome</th>
              </tr>
            </thead>
            <tbody>
              @forelse ($lista as $img)
                <tr style="border-bottom: 1px solid #ccc;">
                  <td style="padding: 8px;">
                    <img src="{{ $img['path'] }}" alt="{{ $img['nome'] }}" style="height: 40px; border-radius: 4px;">
                  </td>
                  <td style="padding: 8px;">{{ $img['nome'] }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="2" style="padding: 8px;">Nenhuma imagem encontrada na categoria {{ $categoria }}.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        @endforeach
      @else
        <p style="padding: 8px;">Nenhuma imagem encontrada.</p>
      @endisset

      <div style="margin-top: 15px; display: flex; gap: 10px;">
        <button>Upload</button>
        <button>Adicionar ao Jogo</button>
      </div>
    </div>










    {{-- Biblioteca de Personagens --}}
    <div id="personagens" class="tab" style="display: none;">
      <h3>Biblioteca de Personagens</h3>
      <input type="text" placeholder="Buscar por nome ou tag" style="width: 100%;">
      <ul>
        <li>Frost (Tag: guerreiro)</li>
        <li>Lility (Tag: arcana)</li>
      </ul>
      <button>Adicionar Personagem</button>
      <button>Adicionar Folheto</button>
    </div>

    {{-- Biblioteca de Músicas --}}
    <div id="musicas" class="tab" style="display: none;">
      <h3>Biblioteca de Músicas</h3>
      <ul>
        <li>🎵 Trilha 1 <button>▶️</button> <button>🔁</button> <input type="range" /></li>
        <li>🎵 Combate <button>⏸️</button> <button>🔁</button> <input type="range" /></li>
      </ul>
      <button>Nova Playlist</button>
      <button>Gerir Áudio</button>
    </div>

    {{-- Macros --}}
    <div id="macros" class="tab" style="display: none;">
      <h3>Macros</h3>
      <ul>
        <li>Macro: Ataque Rápido → 1d20+5</li>
        <li>Macro: Cura → 2d4+2</li>
      </ul>
      <input type="text" placeholder="Nova macro" style="width: 100%;">
      <button>Adicionar Macro</button>
      <hr>
      <h4>Baralhos</h4>
      <ul>
        <li>Cartas de Ação <button>Mostrar</button></li>
      </ul>
      <button>Adicionar Tabela Rolável</button>
    </div>

    {{-- Configurações --}}
    <div id="config" class="tab" style="display: none;">
      <h3>Configurações</h3>
      <details>
        <summary>Personalização</summary>
        <p>Opções futuras...</p>
      </details>
      <details>
        <summary>Gráficos</summary>
        <p>Resolução, animações...</p>
      </details>
      <details>
        <summary>Áudio</summary>
        <p>Volume geral, efeitos...</p>
      </details>
      <details>
        <summary>Chat</summary>
        <p>Preferências de exibição...</p>
      </details>
      <details>
        <summary>Dados</summary>
        <p>Estilo de rolagem, visibilidade...</p>
      </details>
      <details>
        <summary>Atalhos</summary>
        <p>Configuração de teclas...</p>
      </details>
      <button>Voltar como Jogador</button>
      <button>Sair do Jogo</button>
    </div>
  </div>
</div>
