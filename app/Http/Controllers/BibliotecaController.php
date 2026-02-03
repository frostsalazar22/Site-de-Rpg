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
     * Mostra os cards com todas as entidades DO USUÁRIO LOGADO
     */
    public function index()
    {
        // Verificar se usuário está logado
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $userId = $user['id'];

        // Buscar apenas as entidades do usuário logado
        $criaturas = Criatura::where('user_id', $userId)->get();
        $equipamentos = Equipamento::where('user_id', $userId)->get();
        $personagens = Personagem::where('user_id', $userId)->get();
        $magias = Magia::where('user_id', $userId)->get();
        $habilidades = Habilidade::where('user_id', $userId)->get();
        $cenarios = Cenario::where('user_id', $userId)->get();

        // Montar dados do painel de resumo
        $resumoData = $this->buildResumoData($userId, $criaturas, $equipamentos, $personagens, $magias, $habilidades, $cenarios);

        return view('pagina de biblioteca.index', compact(
            'criaturas',
            'equipamentos',
            'personagens',
            'magias',
            'habilidades',
            'cenarios',
            'resumoData'
        ));
    }

    /**
     * Monta os dados para o painel de resumo
     */
    private function buildResumoData($userId, $criaturas, $equipamentos, $personagens, $magias, $habilidades, $cenarios)
    {
        // Contagens
        $counts = [
            'personagens' => $personagens->count(),
            'equipamentos' => $equipamentos->count(),
            'magias' => $magias->count(),
            'criaturas' => $criaturas->count(),
            'habilidades' => $habilidades->count(),
            'cenarios' => $cenarios->count(),
        ];

        $totalItems = array_sum($counts);

        // Combinar todas as entidades para atividades recentes
        $allEntities = collect();

        foreach ($criaturas as $item) {
            $allEntities->push(['name' => $item->nome, 'type' => 'criatura', 'created_at' => $item->created_at, 'updated_at' => $item->updated_at]);
        }
        foreach ($equipamentos as $item) {
            $allEntities->push(['name' => $item->nome, 'type' => 'equipamento', 'created_at' => $item->created_at, 'updated_at' => $item->updated_at]);
        }
        foreach ($personagens as $item) {
            $allEntities->push(['name' => $item->nome, 'type' => 'personagem', 'created_at' => $item->created_at, 'updated_at' => $item->updated_at]);
        }
        foreach ($magias as $item) {
            $allEntities->push(['name' => $item->nome, 'type' => 'magia', 'created_at' => $item->created_at, 'updated_at' => $item->updated_at]);
        }
        foreach ($habilidades as $item) {
            $allEntities->push(['name' => $item->nome, 'type' => 'habilidade', 'created_at' => $item->created_at, 'updated_at' => $item->updated_at]);
        }
        foreach ($cenarios as $item) {
            $allEntities->push(['name' => $item->nome, 'type' => 'cenario', 'created_at' => $item->created_at, 'updated_at' => $item->updated_at]);
        }

        // Atividades recentes (últimas 5 ações)
        $activities = collect();

        // Últimos editados (updated_at != created_at)
        $edited = $allEntities->filter(fn($e) => $e['updated_at'] && $e['created_at'] && $e['updated_at']->gt($e['created_at']))
            ->sortByDesc('updated_at')
            ->take(3)
            ->map(fn($e) => ['name' => $e['name'], 'action' => 'editado', 'time' => $e['updated_at']]);

        // Últimos criados
        $created = $allEntities->sortByDesc('created_at')
            ->take(3)
            ->map(fn($e) => ['name' => $e['name'], 'action' => 'criado', 'time' => $e['created_at']]);

        $activities = $edited->merge($created)->sortByDesc('time')->take(5)->values();

        // Alertas (exemplos de possíveis alertas)
        $alerts = [];

        if ($counts['personagens'] === 0) {
            $alerts[] = ['title' => 'Nenhum personagem criado', 'count' => 0, 'type' => 'warning'];
        }

        // Calcular completude (exemplo: ter pelo menos 1 de cada tipo = 100%)
        $typesWithContent = collect($counts)->filter(fn($c) => $c > 0)->count();
        $completion = round(($typesWithContent / 6) * 100);

        return [
            'counts' => $counts,
            'total_items' => $totalItems,
            'completion' => $completion,
            'activities' => $activities,
            'alerts' => $alerts,
        ];
    }

    /**
     * Página de visualização de uma entidade específica
     * Valida que a entidade pertence ao usuário logado
     */
    public function show(string $tipo, int $id)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $entidade = $this->getEntidade($tipo, $id);

        if (!$entidade || $entidade->user_id !== $user['id']) {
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
     * Mostra apenas entidades do usuário logado
     */
    public function lista(string $tipo)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $entidades = $this->getTodasEntidades($tipo, $user['id']);

        return view('pagina de form list/index', [
            'painelCentral' => "pagina de form list/$tipo/painel-form-list",
            'entidades' => $entidades,
            'tipo' => $tipo,
            'tipoAtual' => $tipo
        ]);
    }

    /**
     * Página de criação de nova entidade
     * Cria entidade vinculada ao usuário logado
     */
    public function create(string $tipo)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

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
     * Valida que a entidade pertence ao usuário logado
     */
    public function edit(string $tipo, int $id)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login');
        }

        $entidade = $this->getEntidade($tipo, $id);

        if (!$entidade || $entidade->user_id !== $user['id']) {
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
     * Obtém todas as entidades de um tipo (do usuário logado)
     */
    private function getTodasEntidades(string $tipo, int $userId = null)
    {
        $query = match ($tipo) {
            'criatura' => Criatura::query(),
            'equipamento' => Equipamento::query(),
            'personagem' => Personagem::query(),
            'magia' => Magia::query(),
            'habilidade' => Habilidade::query(),
            'cenario' => Cenario::query(),
            default => collect()
        };

        if ($userId) {
            $query->where('user_id', $userId);
        }

        return $query->get();
    }
}
