<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Habilidade extends Model
{
    use HasFactory;

    protected $table = 'habilidades';

    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'tipo_imagem',     // upload | link
        'imagem_tipo',     // arquivo | url
        'imagem_valor',    // caminho do arquivo ou URL

        /* =========================
         * IDENTIFICAÇÃO
         * ========================= */
        'nome',
        'tipo',
        'subtipo',
        'alinhamento',
        'classe_desafio',
        'categoria_perigo',

        /* =========================
         * FÍSICO
         * ========================= */
        'tamanho',
        'velocidade',
        'peso_altura',
        'aparencia',
        'presenca_ambiental',
        'localizacao_preferida',

        /* =========================
         * ATRIBUTOS
         * ========================= */
        'for',
        'des',
        'con',
        'int',
        'sab',
        'car',

        /* =========================
         * MECÂNICAS
         * ========================= */
        'iniciativa',
        'sentidos',
        'percepcao_passiva',
        'idiomas',
        'forma_comunicacao',

        /* =========================
         * RESISTÊNCIAS
         * ========================= */
        'resistencias',
        'imunidades',
        'vulnerabilidades',
        'testes_resistencia',
        'pericias',

        /* =========================
         * COMPORTAMENTO
         * ========================= */
        'origem',
        'motivacoes',
        'habito_social',
        'impacto_mundo',

        /* =========================
         * AÇÕES
         * ========================= */
        'ataques_comuns',
        'acoes_especiais',
        'acoes_lendarias',

        /* =========================
         * RECOMPENSAS
         * ========================= */
        'tesouro',
        'conhecimento_obtido',
        'beneficios_temporarios',

        /* =========================
         * NOTAS
         * ========================= */
        'notas_opcionais',
        'evolucao',
        'impacto_ambiente',
        'user_id',
    ];

    /**
     * Relacionamento: Uma habilidade pertence a um usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
