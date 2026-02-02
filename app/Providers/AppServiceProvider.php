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
            // Contagens por entidade
            $counts = [
                'personagens' => Personagem::count(),
                'equipamentos' => Equipamento::count(),
                'magias' => Magia::count(),
                'criaturas' => Criatura::count(),
                'habilidades' => Habilidade::count(),
                'cenarios' => Cenario::count(),
            ];

            $totalItems = array_sum($counts);

            // Percentual simples: proporção de itens com imagem
            $withImage = Personagem::whereNotNull('imagem_valor')->count()
                + Equipamento::whereNotNull('imagem_valor')->count()
                + Magia::whereNotNull('imagem_valor')->count()
                + Criatura::whereNotNull('imagem_valor')->count()
                + Habilidade::whereNotNull('imagem_valor')->count()
                + Cenario::whereNotNull('imagem_valor')->count();

            $completion = $totalItems ? (int) round(($withImage / $totalItems) * 100) : 0;

            // Alertas (exemplos práticos)
            $alerts = [];
            $alerts[] = [
                'title' => 'Criaturas sem imagem',
                'count' => Criatura::whereNull('imagem_valor')->orWhere('imagem_valor', '')->count(),
                'type' => 'yellow'
            ];

            $alerts[] = [
                'title' => 'Itens sem CR definido',
                'count' => Criatura::whereNull('classe_desafio')->orWhere('classe_desafio', '')->count()
                    + Habilidade::whereNull('classe_desafio')->orWhere('classe_desafio', '')->count(),
                'type' => 'red'
            ];

            $alerts[] = [
                'title' => 'Magias sem descrição',
                'count' => Magia::whereNull('efeito_principal')->orWhere('efeito_principal', '')->count(),
                'type' => 'purple'
            ];

            // Atividades recentes: unir últimos eventos de criação/edição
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
                $rows = $m['model']::select('id', 'nome', 'created_at', 'updated_at')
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
