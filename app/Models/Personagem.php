<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Personagem extends Model
{
    use HasFactory;

    protected $table = 'personagens';

    protected $fillable = [
        /* =========================
         * IMAGEM
         * ========================= */
        'tipo_imagem',     // upload | link
        'imagem_tipo',     // arquivo | url (usado no update)
        'imagem_valor',    // caminho do arquivo ou URL

        /* =========================
         * IDENTIFICAÇÃO
         * ========================= */ 
        'nome',
        'raca',
        'classe',
        'subclasse',
        'nivel',
        'experiencia',
        'atributo_principal',
        'bonus_proficiencia',
        'alinhamento',
        'origem_cultural',
        'titulo_reputacao',
        'idade',
        'genero',
        'altura',
        'peso',
        'aparencia',

        /* =========================
         * ATRIBUTOS
         * ========================= */
        'forca',
        'destreza',
        'constituicao',
        'inteligencia',
        'sabedoria',
        'carisma',
        'pontos_vida_max',
        'pontos_vida_atual',
        'classe_armadura',
        'iniciativa',
        'velocidade',
        'condicoes_atuais',

        /* =========================
         * HABILIDADES E MAGIAS
         * ========================= */
        'habilidades_passivas',
        'habilidades_ativas',
        'magias_conhecidas',
        'magias_preparadas',
        'slots_magia',
        'atributo_conjurador',
        'cd_magia',
        'recursos_descanso',
        'habilidade_assinatura',
        'talentos_proficiências',

        /* =========================
         * INVENTÁRIO
         * ========================= */
        'equipamentos_basicos',
        'itens_utilizaveis',
        'itens_chave',
        'itens_maldicao',
        'moedas',
        'peso_carga',
        'recursos',

        /* =========================
         * COMBATE
         * ========================= */
        'acao_principal',
        'acao_bonus',
        'reacao',
        'ataques_magias',
        'tipos_dano',
        'resistencias',
        'fraquezas',
        'testes_resistencia',

        /* =========================
         * PERSONALIDADE
         * ========================= */
        'motivacoes',
        'objetivo_curto',
        'objetivo_longo',
        'crenca_limitante',
        'linha_moral',
        'medos_fraquezas',
        'traços_personalidade',
        'ideais',
        'vinculos',
        'defeitos',

        /* =========================
         * HISTÓRIA
         * ========================= */
        'background',
        'eventos_marcantes',
        'conexoes',
        'segredos',

        /* =========================
         * NOTAS FINAIS
         * ========================= */
        'frases_efeito',
        'user_id',
    ];

    /**
     * Relacionamento: Um personagem pertence a um usuário
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
