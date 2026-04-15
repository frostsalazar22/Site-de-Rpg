<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('magias', function (Blueprint $table) {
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
            $table->string('escola')->nullable();
            $table->integer('nivel')->nullable();
            $table->string('classe_usuario')->nullable();
            $table->string('origem_magia')->nullable();
            $table->string('escala_magia')->nullable();

            /* =========================
             * CONJURAÇÃO
             * ========================= */
            $table->string('acao_conjuracao')->nullable();
            $table->string('custo_conjuracao')->nullable();
            $table->boolean('ritual')->default(false);

            /* =========================
             * COMPONENTES
             * ========================= */
            $table->boolean('verbal')->default(false);
            $table->boolean('somatico')->default(false);
            $table->text('material')->nullable();

            /* =========================
             * EFEITOS
             * ========================= */
            $table->string('alvo')->nullable();
            $table->string('area_efeito')->nullable();
            $table->string('duracao')->nullable();
            $table->string('tipo_efeito')->nullable();
            $table->text('efeito_principal')->nullable();

            /* =========================
             * RESISTÊNCIAS E LIMITES
             * ========================= */
            $table->text('resistencia')->nullable();
            $table->string('limites_uso')->nullable();
            $table->string('interrupcoes')->nullable();

            /* =========================
             * RISCOS E CONSEQUÊNCIAS
             * ========================= */
            $table->text('falha_critica')->nullable();
            $table->text('custo_narrativo')->nullable();
            $table->text('rastro_magico')->nullable();

            /* =========================
             * EVOLUÇÃO E VÍNCULO
             * ========================= */
            $table->text('aprimoramento')->nullable();
            $table->text('vinculo')->nullable();
            $table->text('variacoes_regionais')->nullable();

            /* =========================
             * RELACIONAMENTO
             * ========================= */
            $table->unsignedBigInteger('user_id');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('magias');
    }
};
