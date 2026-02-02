<?php

namespace App\Http\Controllers;

use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Personagem;
use App\Models\Magia;
use App\Models\Habilidade;
use App\Models\Cenario;
use Illuminate\Http\Request;

class BibliotecaController extends Controller
{
    /**
     * Página inicial da biblioteca
     * Mostra os cards com todas as entidades
     */
    public function index()
    {
        $criaturas = Criatura::all();
        $equipamentos = Equipamento::all();
        $personagens = Personagem::all();
        $magias = Magia::all();
        $habilidades = Habilidade::all();
        $cenarios = Cenario::all();

        return view('pagina de biblioteca.index', compact(
            'criaturas',
            'equipamentos',
            'personagens',
            'magias',
            'habilidades',
            'cenarios'
        ));
    }

    /**
     * Página de visualização de uma entidade específica
     * Acessada pelo clique nos cards da biblioteca
     */
    public function show(string $tipo, int $id)
    {
        $entidade = $this->getEntidade($tipo, $id);

        if (!$entidade) {
            abort(404, "Entidade não encontrada");
        }

        return view('pagina de form show/index', [
            'painelCentral' => "pagina de form show/$tipo/painel-form-show",
            'tipoAtual' => $tipo,
            $tipo => $entidade
        ]);
    }

    /**
     * Página de listagem de entidades por tipo
     * Acessada pelo sidebar_açoes (Voltar à Lista)
     */
    public function lista(string $tipo)
    {
        $entidades = $this->getTodasEntidades($tipo);

        return view('pagina de form list/index', [
            'painelCentral' => "pagina de form list/$tipo/painel-form-list",
            'entidades' => $entidades,
            'tipo' => $tipo,
            'tipoAtual' => $tipo
        ]);
    }

    /**
     * Página de criação de nova entidade
     * Acessada pelo menu lateral (Formulários > Tipo)
     */
    public function create(string $tipo)
    {
        $paineisPermitidos = [
            'personagem',
            'criatura',
            'equipamento',
            'magia',
            'habilidade',
            'cenario'
        ];

        if (!in_array($tipo, $paineisPermitidos)) {
            $tipo = 'personagem';
        }

        return view('pagina de form create/index', [
            'painelCentral' => "pagina de form create/$tipo/painel-form-create",
            'tipoAtual' => $tipo
        ]);
    }

    /**
     * Página de edição de uma entidade
     * Acessada pelo sidebar_açoes (Editar)
     */
    public function edit(string $tipo, int $id)
    {
        $entidade = $this->getEntidade($tipo, $id);

        if (!$entidade) {
            abort(404, "Entidade não encontrada");
        }

        return view('pagina de form edit/index', [
            'painelCentral' => "pagina de form edit/$tipo/painel-form-edit",
            'tipoAtual' => $tipo,
            $tipo => $entidade
        ]);
    }

    /**
     * Obtém a entidade baseado no tipo
     */
    private function getEntidade(string $tipo, int $id)
    {
        return match ($tipo) {
            'criatura' => Criatura::find($id),
            'equipamento' => Equipamento::find($id),
            'personagem' => Personagem::find($id),
            'magia' => Magia::find($id),
            'habilidade' => Habilidade::find($id),
            'cenario' => Cenario::find($id),
            default => null
        };
    }

    /**
     * Obtém todas as entidades de um tipo
     */
    private function getTodasEntidades(string $tipo)
    {
        return match ($tipo) {
            'criatura' => Criatura::all(),
            'equipamento' => Equipamento::all(),
            'personagem' => Personagem::all(),
            'magia' => Magia::all(),
            'habilidade' => Habilidade::all(),
            'cenario' => Cenario::all(),
            default => collect()
        };
    }
}
