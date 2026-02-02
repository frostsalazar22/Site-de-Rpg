<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            // upload | link (controle de formulário)
            $table->enum('tipo_imagem', ['upload', 'link'])->nullable();

            // arquivo = upload | url = link externo
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();


            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */ 
            $table->string('nome');
            $table->string('categoria')->nullable();
            $table->string('tipo_uso')->nullable();
            $table->string('classe_necessaria')->nullable();
            $table->string('raridade')->nullable();
            $table->integer('nivel_recomendado')->nullable();
            $table->string('tier_campanha')->nullable();

            /* =========================
             * REQUISITOS E ATRIBUTOS
             * ========================= */
            $table->text('requisitos')->nullable();
            $table->text('bonus')->nullable();
            $table->text('condicao_bonus')->nullable();
            $table->string('limite_bonus')->nullable();
            $table->decimal('peso', 8, 2)->nullable();

            /* =========================
             * ESTADO DO ITEM
             * ========================= */
            $table->string('estado_item')->nullable();
            $table->integer('durabilidade_max')->nullable();
            $table->integer('durabilidade_atual')->nullable();
            $table->text('consequencia_quebra')->nullable();

            /* =========================
             * HABILIDADES
             * ========================= */
            $table->text('habilidades_passivas')->nullable();
            $table->text('habilidades_ativas')->nullable();
            $table->text('custo_ativacao')->nullable();
            $table->string('recarga')->nullable();
            $table->string('acao_combate')->nullable();
            $table->string('afinidade_elemental')->nullable();
            $table->text('encantamentos')->nullable();

            /* =========================
             * RISCOS E CUSTOS
             * ========================= */
            $table->text('efeitos_colaterais')->nullable();
            $table->text('atencao_indesejada')->nullable();
            $table->text('preco_narrativo')->nullable();

            /* =========================
             * VÍNCULO COM O PORTADOR
             * ========================= */
            $table->string('escolha_portador')->nullable();
            $table->text('reacao_emocional')->nullable();
            $table->text('progressao')->nullable();

            /* =========================
             * HISTÓRIA E ORIGEM
             * ========================= */
            $table->text('historia')->nullable();
            $table->string('local_origem')->nullable();
            $table->text('curiosidades')->nullable();
            $table->text('conexoes')->nullable();

            /* =========================
             * ECONOMIA E EVOLUÇÃO
             * ========================= */
            $table->decimal('preco', 10, 2)->nullable();
            $table->text('restricao_uso')->nullable();
            $table->text('evolucoes')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};
