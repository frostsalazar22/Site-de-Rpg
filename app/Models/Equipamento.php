<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipamento extends Model
{
    use HasFactory;

    protected $table = 'equipamentos';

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
        'categoria',
        'tipo_uso',
        'classe_necessaria',
        'raridade',
        'nivel_recomendado',
        'tier_campanha',

        /* =========================
         * REQUISITOS E ATRIBUTOS
         * ========================= */
        'requisitos',
        'bonus',
        'condicao_bonus',
        'limite_bonus',
        'peso',

        /* =========================
         * ESTADO DO ITEM
         * ========================= */
        'estado_item',
        'durabilidade_max',
        'durabilidade_atual',
        'consequencia_quebra',

        /* =========================
         * HABILIDADES
         * ========================= */
        'habilidades_passivas',
        'habilidades_ativas',
        'custo_ativacao',
        'recarga',
        'acao_combate',
        'afinidade_elemental',
        'encantamentos',

        /* =========================
         * RISCOS
         * ========================= */
        'efeitos_colaterais',
        'atencao_indesejada',
        'preco_narrativo',

        /* =========================
         * VÍNCULO
         * ========================= */
        'escolha_portador',
        'reacao_emocional',
        'progressao',

        /* =========================
         * HISTÓRIA
         * ========================= */
        'historia',
        'local_origem',
        'curiosidades',
        'conexoes',

        /* =========================
         * ECONOMIA
         * ========================= */
        'preco',
        'restricao_uso',
        'evolucoes',
        'user_id',
    ];

    /**
     * Relacionamento: Um equipamento pertence a um usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
