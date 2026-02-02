<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cenarios', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            // upload | link (controle do formulário)
            $table->enum('tipo_imagem', ['upload', 'link'])->nullable();

            // arquivo = upload | url = link externo
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();

            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            $table->string('nome');
            $table->string('tipo')->nullable();
            $table->string('ambientacao')->nullable();
            $table->string('periodo_temporal')->nullable();

            /* =========================
             * GEOGRAFIA E AMBIENTE
             * ========================= */
            $table->text('descricao_fisica')->nullable();
            $table->string('clima')->nullable();
            $table->text('recursos_naturais')->nullable();
            $table->text('locais_importantes')->nullable();

            /* =========================
             * POPULAÇÃO E CULTURA
             * ========================= */
            $table->text('racas_especies')->nullable();
            $table->text('sociedade')->nullable();
            $table->text('crencas_religiao')->nullable();
            $table->text('linguas_costumes')->nullable();

            /* =========================
             * HISTÓRIA E POLÍTICA
             * ========================= */
            $table->text('eventos_importantes')->nullable();
            $table->text('conflitos_atuais')->nullable();
            $table->text('lideres_personagens')->nullable();
            $table->text('aliancas_inimizades')->nullable();

            /* =========================
             * MAGIA E TECNOLOGIA
             * ========================= */
            $table->string('nivel_tecnologico')->nullable();
            $table->string('presenca_magia')->nullable();
            $table->text('instituicoes_magicas_cientificas')->nullable();

            /* =========================
             * AMEAÇAS E DESAFIOS
             * ========================= */
            $table->text('inimigos_comuns')->nullable();
            $table->text('perigos_naturais')->nullable();
            $table->text('conflitos_internos')->nullable();
            $table->text('misterios_segredos')->nullable();

            /* =========================
             * EXPLORAÇÃO E INTERAÇÃO
             * ========================= */
            $table->text('locais_aventuras')->nullable();
            $table->text('npcs_importantes')->nullable();
            $table->text('recursos_jogadores')->nullable();
            $table->text('recompensas_tesouros')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('cenarios');
    }
};
