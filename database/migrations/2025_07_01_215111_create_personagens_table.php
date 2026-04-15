<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('personagens', function (Blueprint $table) {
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
            $table->string('raca')->nullable();
            $table->string('classe')->nullable();
            $table->string('subclasse')->nullable();
            $table->integer('nivel')->nullable();
            $table->text('experiencia')->nullable();
            $table->string('atributo_principal')->nullable();
            $table->integer('bonus_proficiencia')->nullable();
            $table->string('alinhamento')->nullable();
            $table->string('origem_cultural')->nullable();
            $table->string('titulo_reputacao')->nullable();
            $table->integer('idade')->nullable();
            $table->string('genero')->nullable();
            $table->string('altura')->nullable();
            $table->string('peso')->nullable();
            $table->text('aparencia')->nullable();

            /* =========================
             * ATRIBUTOS
             * ========================= */
            $table->integer('forca')->nullable();
            $table->integer('destreza')->nullable();
            $table->integer('constituicao')->nullable();
            $table->integer('inteligencia')->nullable();
            $table->integer('sabedoria')->nullable();
            $table->integer('carisma')->nullable();
            $table->integer('pontos_vida_max')->nullable();
            $table->integer('pontos_vida_atual')->nullable();
            $table->integer('classe_armadura')->nullable();
            $table->integer('iniciativa')->nullable();
            $table->string('velocidade')->nullable();
            $table->text('condicoes_atuais')->nullable();

            /* =========================
             * HABILIDADES E MAGIAS
             * ========================= */
            $table->text('habilidades_passivas')->nullable();
            $table->text('habilidades_ativas')->nullable();
            $table->text('magias_conhecidas')->nullable();
            $table->text('magias_preparadas')->nullable();
            $table->text('slots_magia')->nullable();
            $table->string('atributo_conjurador')->nullable();
            $table->integer('cd_magia')->nullable();
            $table->text('recursos_descanso')->nullable();
            $table->string('habilidade_assinatura')->nullable();
            $table->text('talentos_proficiências')->nullable();

            /* =========================
             * INVENTÁRIO
             * ========================= */
            $table->text('equipamentos_basicos')->nullable();
            $table->text('itens_utilizaveis')->nullable();
            $table->text('itens_chave')->nullable();
            $table->text('itens_maldicao')->nullable();
            $table->text('moedas')->nullable();
            $table->decimal('peso_carga', 8, 2)->nullable();
            $table->text('recursos')->nullable();

            /* =========================
             * COMBATE
             * ========================= */
            $table->text('acao_principal')->nullable();
            $table->text('acao_bonus')->nullable();
            $table->text('reacao')->nullable();
            $table->text('ataques_magias')->nullable();
            $table->text('tipos_dano')->nullable();
            $table->text('resistencias')->nullable();
            $table->text('fraquezas')->nullable();
            $table->text('testes_resistencia')->nullable();

            /* =========================
             * PERSONALIDADE
             * ========================= */
            $table->text('motivacoes')->nullable();
            $table->text('objetivo_curto')->nullable();
            $table->text('objetivo_longo')->nullable();
            $table->text('crenca_limitante')->nullable();
            $table->string('linha_moral')->nullable();
            $table->text('medos_fraquezas')->nullable();
            $table->text('traços_personalidade')->nullable();
            $table->text('ideais')->nullable();
            $table->text('vinculos')->nullable();
            $table->text('defeitos')->nullable();

            /* =========================
             * HISTÓRIA
             * ========================= */
            $table->text('background')->nullable();
            $table->text('eventos_marcantes')->nullable();
            $table->text('conexoes')->nullable();
            $table->text('segredos')->nullable();

            /* =========================
             * NOTAS FINAIS
             * ========================= */
            $table->text('frases_efeito')->nullable();

            // Multi-tenancy: controle de usuário
            $table->unsignedBigInteger('user_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('personagens');
    }
};
