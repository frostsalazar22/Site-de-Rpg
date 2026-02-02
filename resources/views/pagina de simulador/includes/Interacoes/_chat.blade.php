<!-- ===================================================== -->
<!-- 💬 ABA DE CHAT — Frost RPG System                     -->
<!-- ===================================================== -->
<link rel="stylesheet" href="{{ asset('css/pagina%20de%20simulador/modules/aba-chat.css') }}">

<div class="tab-content chat-window" id="aba-chat">

    <div class="chat-messages" id="chatMessages">

        @php
            use App\Http\Controllers\AbaChatController;
            $chatController = new AbaChatController();
            $messages = $chatController->carregar();
        @endphp

        @forelse ($messages as $msg)

            {{-- TEXTO --}}
            @if ($msg->type === 'text')
                <div class="message">
                    <div class="avatar" style="background:#3b82f6;">
                        {{ strtoupper(substr($msg->author_name, 0, 2)) }}
                    </div>

                    <div class="bubble {{ $msg->role }}">
                        <div class="name">{{ $msg->author_name }}</div>
                        <div class="text">{{ $msg->content }}</div>
                        <div class="time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endif

            {{-- DADOS --}}
            @if ($msg->type === 'dice')
                <div class="message dice-roll">
                    <div class="bubble dice">
                        <div class="name">🎲 Rolagem de Dados</div>
                        <div class="text">{!! $msg->content !!}</div>
                        <div class="time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endif

            {{-- FICHA --}}
            @if ($msg->type === 'ficha')
                <div class="message">
                    <div class="avatar" style="background:#6366f1;">📄</div>

                    <div class="bubble player">
                        <div class="name">{{ $msg->author_name }}</div>
                        <div class="text">
                            <img src="{{ asset($msg->image_path) }}"
                                 style="max-width:160px;border-radius:10px;">
                        </div>
                        <div class="time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endif

            {{-- IMAGEM --}}
            @if ($msg->type === 'image')
                <div class="message">
                    <div class="avatar" style="background:#0ea5e9;">🖼️</div>

                    <div class="bubble player">
                        <div class="name">{{ $msg->author_name }}</div>
                        <div class="text">
                            <img src="{{ asset($msg->image_path) }}"
                                 style="max-width:220px;border-radius:12px;">
                        </div>
                        <div class="time">{{ $msg->created_at->format('H:i') }}</div>
                    </div>
                </div>
            @endif

        @empty
            <div class="message dice-roll">
                <div class="bubble dice">
                    <div class="text">Nenhuma mensagem ainda.</div>
                </div>
            </div>
        @endforelse

    </div>

    {{-- INPUT — NÃO ALTERADO --}}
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
    </div>

</div>
