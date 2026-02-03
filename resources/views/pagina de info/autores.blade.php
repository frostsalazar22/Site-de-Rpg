@extends('layouts.app')

@section('title', 'Autores do Projeto')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/pagina de info/pagina_autores.css') }}">
@endsection

@section('content')

<main class="aaa-container">

    <!-- BOTÃO VOLTAR -->
    <a href="{{ route('informacoes') }}" class="btn-voltar" aria-label="Voltar">
        ←
    </a>

    <!-- COLUNA FROST -->
    <section class="autor-col frost">
        <h1 class="autor-nome">Frost Salazar</h1>

        <div class="autor-card">
            <img src="https://i.pinimg.com/736x/bf/59/fc/bf59fc120bff968c1cd04b7429538fe5.jpg" alt="Frost">

            <div class="autor-secao">
                <h3>O Usuário</h3>
                <p>
                    Frost é engenheiro mecânico e futuro engenheiro de software,
                    com forte inclinação para tecnologia, sistemas complexos
                    e desenvolvimento criativo.
                </p>
            </div>

            <div class="autor-secao">
                <h3>Gostos & Interesses</h3>
                <p>
                    Apaixonado por jogos, RPG e seus aspectos técnicos e narrativos,
                    Frost tem grande interesse em desenvolvimento 3D, imersão visual
                    e construção de experiências interativas.
                </p>
            </div>

            <div class="autor-secao">
                <h3>Contribuição no Projeto</h3>
                <p>
                    Criador do site, é o responsável pela concepção visual,
                    estrutura geral e integração dos sistemas, garantindo
                    identidade, coerência e experiência ao projeto.
                </p>
            </div>

            <div class="autor-contato">
                <span>Whats: <strong>em breve</strong></span>
                <span>Discord: <strong>Frost#0000</strong></span>
            </div>
        </div>
    </section>

    <!-- DIVISOR CENTRAL -->
    <div class="divisor"></div>

    <!-- COLUNA KING -->
    <section class="autor-col king">
        <h1 class="autor-nome">Kingdreemun</h1>

        <div class="autor-card">
            <img src="https://i.pinimg.com/736x/c3/36/59/c3365930854b0327909059cc07cc85e7.jpg" alt="Kingdreemun">

            <div class="autor-secao">
                <h3>O Usuário</h3>
                <p>
                    Kingdreemun é futuro engenheiro de software e mestre de RPG,
                    atuando ativamente na condução de campanhas e sistemas
                    narrativos complexos.
                </p>
            </div>

            <div class="autor-secao">
                <h3>Gostos & Interesses</h3>
                <p>
                    Possui profundo interesse por regras, fichas, balanceamento
                    e construção de sistemas de RPG, apoiado por uma vasta
                    coleção de livros e materiais especializados.
                </p>
            </div>

            <div class="autor-secao">
                <h3>Contribuição no Projeto</h3>
                <p>
                    Responsável pela API e pelos sistemas centrais do projeto,
                    estruturando dados, regras e lógicas que sustentam
                    toda a plataforma.
                </p>
            </div>

            <div class="autor-contato">
                <span>Whats: <strong>em breve</strong></span>
                <span>Discord: <strong>Kingdreemun#0000</strong></span>
            </div>
        </div>
    </section>

</main>

@endsection
