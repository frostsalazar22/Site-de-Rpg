<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('habilidades', function (Blueprint $table) {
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
            $table->string('tipo')->nullable();
            $table->string('subtipo')->nullable();
            $table->string('alinhamento')->nullable();
            $table->string('classe_desafio')->nullable();
            $table->string('categoria_perigo')->nullable();

            /* =========================
             * FÍSICO
             * ========================= */
            $table->string('tamanho')->nullable();
            $table->string('velocidade')->nullable();
            $table->string('peso_altura')->nullable();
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
             * MECÂNICAS
             * ========================= */
            $table->integer('iniciativa')->nullable();
            $table->text('sentidos')->nullable();
            $table->integer('percepcao_passiva')->nullable();
            $table->string('idiomas')->nullable();
            $table->string('forma_comunicacao')->nullable();

            /* =========================
             * RESISTÊNCIAS
             * ========================= */
            $table->text('resistencias')->nullable();
            $table->text('imunidades')->nullable();
            $table->text('vulnerabilidades')->nullable();
            $table->text('testes_resistencia')->nullable();
            $table->text('pericias')->nullable();

            /* =========================
             * COMPORTAMENTO
             * ========================= */
            $table->string('origem')->nullable();
            $table->text('motivacoes')->nullable();
            $table->string('habito_social')->nullable();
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
             * NOTAS
             * ========================= */
            $table->text('notas_opcionais')->nullable();
            $table->text('evolucao')->nullable();
            $table->text('impacto_ambiente')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('habilidades');
    }
};
