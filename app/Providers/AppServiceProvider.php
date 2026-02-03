<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\DB;
use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Personagem;
use App\Models\Magia;
use App\Models\Habilidade;
use App\Models\Cenario;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Compartilha dados do painel de resumo com a view específica
        View::composer('pagina de biblioteca/partes/resumo', function ($view) {
            // Verificar se há usuário logado
            $user = session('user');
            if (!$user) {
                $view->with('resumoData', [
                    'counts' => [
                        'personagens' => 0,
                        'equipamentos' => 0,
                        'magias' => 0,
                        'criaturas' => 0,
                        'habilidades' => 0,
                        'cenarios' => 0,
                    ],
                    'total_items' => 0,
                    'completion' => 0,
                    'alerts' => [],
                    'activities' => collect(),
                ]);
                return;
            }

            $userId = $user['id'];

            // Contagens por entidade - FILTRADO POR USUÁRIO
            $counts = [
                'personagens' => Personagem::where('user_id', $userId)->count(),
                'equipamentos' => Equipamento::where('user_id', $userId)->count(),
                'magias' => Magia::where('user_id', $userId)->count(),
                'criaturas' => Criatura::where('user_id', $userId)->count(),
                'habilidades' => Habilidade::where('user_id', $userId)->count(),
                'cenarios' => Cenario::where('user_id', $userId)->count(),
            ];

            $totalItems = array_sum($counts);

            // Percentual simples: proporção de itens com imagem - FILTRADO POR USUÁRIO
            $withImage = Personagem::where('user_id', $userId)->whereNotNull('imagem_valor')->count()
                + Equipamento::where('user_id', $userId)->whereNotNull('imagem_valor')->count()
                + Magia::where('user_id', $userId)->whereNotNull('imagem_valor')->count()
                + Criatura::where('user_id', $userId)->whereNotNull('imagem_valor')->count()
                + Habilidade::where('user_id', $userId)->whereNotNull('imagem_valor')->count()
                + Cenario::where('user_id', $userId)->whereNotNull('imagem_valor')->count();

            $completion = $totalItems ? (int) round(($withImage / $totalItems) * 100) : 0;

            // Alertas (exemplos práticos) - FILTRADO POR USUÁRIO
            $alerts = [];
            $alerts[] = [
                'title' => 'Criaturas sem imagem',
                'count' => Criatura::where('user_id', $userId)
                    ->where(function($q) {
                        $q->whereNull('imagem_valor')->orWhere('imagem_valor', '');
                    })->count(),
                'type' => 'yellow'
            ];

            $alerts[] = [
                'title' => 'Itens sem CR definido',
                'count' => Criatura::where('user_id', $userId)
                        ->where(function($q) {
                            $q->whereNull('classe_desafio')->orWhere('classe_desafio', '');
                        })->count()
                    + Habilidade::where('user_id', $userId)
                        ->where(function($q) {
                            $q->whereNull('classe_desafio')->orWhere('classe_desafio', '');
                        })->count(),
                'type' => 'red'
            ];

            $alerts[] = [
                'title' => 'Magias sem descrição',
                'count' => Magia::where('user_id', $userId)
                    ->where(function($q) {
                        $q->whereNull('efeito_principal')->orWhere('efeito_principal', '');
                    })->count(),
                'type' => 'purple'
            ];

            // Atividades recentes: unir últimos eventos de criação/edição - FILTRADO POR USUÁRIO
            $events = collect();
            $models = [
                ['model' => Personagem::class, 'label' => 'Personagem'],
                ['model' => Equipamento::class, 'label' => 'Equipamento'],
                ['model' => Magia::class, 'label' => 'Magia'],
                ['model' => Criatura::class, 'label' => 'Criatura'],
                ['model' => Habilidade::class, 'label' => 'Habilidade'],
                ['model' => Cenario::class, 'label' => 'Cenario'],
            ];

            foreach ($models as $m) {
                $rows = $m['model']::where('user_id', $userId)
                    ->select('id', 'nome', 'created_at', 'updated_at')
                    ->orderBy('updated_at', 'desc')
                    ->limit(5)
                    ->get();

                foreach ($rows as $r) {
                    $time = $r->updated_at && $r->updated_at->gt($r->created_at) ? $r->updated_at : $r->created_at;
                    $action = $r->updated_at && $r->updated_at->gt($r->created_at) ? 'editado' : 'criado';
                    $events->push([
                        'type' => $m['label'],
                        'name' => $r->nome ?? ($m['label'] . ' #' . $r->id),
                        'action' => $action,
                        'time' => $time,
                    ]);
                }
            }

            $sorted = $events->sortByDesc('time')->values()->take(5);

            $view->with('resumoData', [
                'counts' => $counts,
                'total_items' => $totalItems,
                'completion' => $completion,
                'alerts' => $alerts,
                'activities' => $sorted,
            ]);
        });
    }
}
