<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('criaturas', function (Blueprint $table) {
            $table->id();

            /* =========================
             * IMAGEM
             * ========================= */
            $table->enum('imagem_tipo', ['arquivo', 'url'])->nullable();
            $table->text('imagem_valor')->nullable();

            /* =========================
             * IDENTIFICAÇÃO
             * ========================= */
            $table->string('nome');
            $table->string('tipo')->nullable();
            $table->string('subtipo')->nullable();
            $table->string('alinhamento')->nullable();
            $table->string('classe_desafio')->nullable();
            $table->string('categoria_perigo')->nullable();

            /* =========================
             * CARACTERÍSTICAS FÍSICAS
             * ========================= */
            $table->string('tamanho')->nullable();
            $table->string('velocidade')->nullable();
            $table->string('peso_altura')->nullable();
            $table->string('pontos_vida')->nullable();
            $table->string('classe_armadura')->nullable();
            $table->text('aparencia')->nullable();
            $table->text('presenca_ambiental')->nullable();
            $table->string('localizacao_preferida')->nullable();

            /* =========================
             * ATRIBUTOS
             * ========================= */
            $table->integer('for')->nullable();
            $table->integer('des')->nullable();
            $table->integer('con')->nullable();
            $table->integer('int')->nullable();
            $table->integer('sab')->nullable();
            $table->integer('car')->nullable();

            /* =========================
             * MECÂNICAS GERAIS
             * ========================= */
            $table->string('iniciativa')->nullable();
            $table->text('sentidos')->nullable();
            $table->string('percepcao_passiva')->nullable();
            $table->string('idiomas')->nullable();
            $table->text('forma_comunicacao')->nullable();

            /* =========================
             * RESISTÊNCIAS E PERÍCIAS
             * ========================= */
            $table->text('resistencias')->nullable();
            $table->text('imunidades')->nullable();
            $table->text('vulnerabilidades')->nullable();
            $table->string('testes_resistencia')->nullable();
            $table->text('pericias')->nullable();

            /* =========================
             * COMPORTAMENTO E LORE
             * ========================= */
            $table->text('origem')->nullable();
            $table->text('motivacoes')->nullable();
            $table->text('habito_social')->nullable();
            $table->text('impacto_mundo')->nullable();

            /* =========================
             * AÇÕES
             * ========================= */
            $table->text('ataques_comuns')->nullable();
            $table->text('acoes_especiais')->nullable();
            $table->text('acoes_lendarias')->nullable();

            /* =========================
             * RECOMPENSAS
             * ========================= */
            $table->text('tesouro')->nullable();
            $table->text('conhecimento_obtido')->nullable();
            $table->text('beneficios_temporarios')->nullable();

            /* =========================
             * NOTAS FINAIS
             * ========================= */
            $table->text('notas_opcionais')->nullable();
            $table->text('evolucao')->nullable();
            $table->text('impacto_ambiente')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('criaturas');
    }
};
