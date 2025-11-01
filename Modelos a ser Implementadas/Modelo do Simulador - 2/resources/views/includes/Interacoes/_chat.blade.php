<!-- ===================================================== -->
<!-- 💬 ABA DE CHAT — Frost RPG System                     -->
<!-- ===================================================== -->
<div class="tab-content chat-window" id="aba-chat">
    
    <!-- ========================= -->
    <!-- 💬 LISTA DE MENSAGENS     -->
    <!-- ========================= -->
    <div class="chat-messages" id="chatMessages">

        {{-- Exemplo de mensagens estáticas iniciais --}}
        <div class="message">
            <div class="avatar" style="background:#3b82f6;">MC</div>
            <div class="bubble player">
                <div class="name">Marcus Chen</div>
                <div class="text">Vou tentar hackear o sistema de segurança do prédio.</div>
                <div class="time">14:23</div>
            </div>
        </div>

        <div class="message">
            <div class="avatar" style="background:#22c55e;">ZN</div>
            <div class="bubble player">
                <div class="name">Zara Nakamura</div>
                <div class="text">Boa ideia! Eu vou ficar de vigia enquanto você trabalha.</div>
                <div class="time">14:24</div>
            </div>
        </div>

        <div class="message">
            <div class="avatar" style="background:#6366f1;">GM</div>
            <div class="bubble gm">
                <div class="name">Game Master</div>
                <div class="text">Faça um teste de Hacking (Inteligência + Tecnologia). Dificuldade 15.</div>
                <div class="time">14:25</div>
            </div>
        </div>

        <div class="message dice-roll">
            <div class="bubble dice">
                <div class="name">🎲 Rolagem de Dados</div>
                <div class="text">Marcus Chen rolou 1d20+8: <strong>19 (Sucesso!)</strong></div>
                <div class="time">14:26</div>
            </div>
        </div>

    </div> <!-- /.chat-messages -->


    <!-- ========================= -->
    <!-- ⌨️ CAMPO DE ENTRADA FIXO  -->
    <!-- ========================= -->
    <div class="chat-input">
        <form id="chatForm" onsubmit="return false;">
            <div class="input-row">
                <input type="text" placeholder="Digite sua mensagem..." id="chatInput" autocomplete="off">
                <button type="button" class="send-btn" id="sendBtn">➤</button>
            </div>
            <div class="icons">
                <button type="button" title="Rolagem de Dados">🎲</button>
                <button type="button" title="Enviar Ficha">📄</button>
                <button type="button" title="Enviar Imagem">🖼️</button>
            </div>
        </form>
    </div> <!-- /.chat-input -->

</div> <!-- /.chat-window -->
