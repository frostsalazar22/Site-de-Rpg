<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Criatura extends Model
{
    use HasFactory;

    protected $table = 'criaturas';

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
        'subtipo',
        'alinhamento',
        'classe_desafio',
        'categoria_perigo',

        /* =========================
         * CARACTERÍSTICAS FÍSICAS
         * ========================= */
        'tamanho',
        'velocidade',
        'peso_altura',
        'pontos_vida',
        'classe_armadura',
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
         * MECÂNICAS GERAIS
         * ========================= */
        'iniciativa',
        'sentidos',
        'percepcao_passiva',
        'idiomas',
        'forma_comunicacao',

        /* =========================
         * RESISTÊNCIAS E PERÍCIAS
         * ========================= */
        'resistencias',
        'imunidades',
        'vulnerabilidades',
        'testes_resistencia',
        'pericias',

        /* =========================
         * COMPORTAMENTO E LORE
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
         * NOTAS FINAIS
         * ========================= */
        'notas_opcionais',
        'evolucao',
        'impacto_ambiente',
        'user_id',
    ];

    /**
     * Relacionamento: Uma criatura pertence a um usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}