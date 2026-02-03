<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cenario extends Model
{
    use HasFactory;

    protected $table = 'cenarios';

    /**
     * Campos permitidos para mass assignment
     * Totalmente alinhados com o CenarioController
     */
    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'imagem_tipo',     // arquivo | url
        'imagem_valor',    // caminho do arquivo ou URL

        /* =========================
         * IDENTIFICAÇÃO
         * ========================= */
        'nome',
        'tipo',
        'ambientacao',
        'periodo_temporal',

        /* =========================
         * GEOGRAFIA E AMBIENTE
         * ========================= */
        'descricao_fisica',
        'clima',
        'recursos_naturais',
        'locais_importantes',

        /* =========================
         * POPULAÇÃO E CULTURA
         * ========================= */
        'racas_especies',
        'sociedade',
        'crencas_religiao',
        'linguas_costumes',

        /* =========================
         * HISTÓRIA E POLÍTICA
         * ========================= */
        'eventos_importantes',
        'conflitos_atuais',
        'lideres_personagens',
        'aliancas_inimizades',

        /* =========================
         * MAGIA E TECNOLOGIA
         * ========================= */
        'nivel_tecnologico',
        'presenca_magia',
        'instituicoes_magicas_cientificas',

        /* =========================
         * AMEAÇAS E DESAFIOS
         * ========================= */
        'inimigos_comuns',
        'perigos_naturais',
        'conflitos_internos',
        'misterios_segredos',
        /* =========================
         * EXPLORAÇÃO E INTERAÇÃO
         * ========================= */
        'locais_aventuras',
        'npcs_importantes',
        'recursos_jogadores',
        'recompensas_tesouros',
        'user_id',
    ];

    /**
     * Relacionamento: Um cenário pertence a um usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
