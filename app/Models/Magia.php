<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Magia extends Model
{
    use HasFactory;

    protected $table = 'magias';
    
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
        'escola',
        'nivel',
        'classe_usuario',
        'origem_magia',
        'escala_magia',

        /* =========================
         * CONJURAÇÃO
         * ========================= */
        'acao_conjuracao',
        'custo_conjuracao',
        'ritual',

        /* =========================
         * COMPONENTES
         * ========================= */
        'verbal',
        'somatico',
        'material',

        /* =========================
         * EFEITOS
         * ========================= */
        'alvo',
        'area_efeito',
        'duracao',
        'tipo_efeito',
        'efeito_principal',

        /* =========================
         * RESISTÊNCIAS E LIMITES
         * ========================= */
        'resistencia',
        'limites_uso',
        'interrupcoes',

        /* =========================
         * RISCOS E CONSEQUÊNCIAS
         * ========================= */
        'falha_critica',
        'custo_narrativo',
        'rastro_magico',

        /* =========================
         * EVOLUÇÃO E VÍNCULO
         * ========================= */
        'aprimoramento',
        'vinculo',
        'variacoes_regionais',
        'user_id',

    ];

    /**
     * Relacionamento: Uma magia pertence a um usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
