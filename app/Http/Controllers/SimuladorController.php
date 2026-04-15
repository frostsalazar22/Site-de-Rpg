<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Personagem;
use App\Models\Criatura;
use App\Models\Equipamento;
use App\Models\Magia;
use App\Models\Habilidade;
use App\Models\Cenario;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SimuladorController extends Controller
{
    // Página inicial para escolher o modo
    public function escolherModo()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('erro', 'Você precisa estar logado para acessar o simulador.');
        }

        return view('pagina de modosimulador.index');
    }

    // Página do simulador com validação
    public function simulador(Request $request)
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('erro', 'Você precisa estar logado para acessar o simulador.');
        }

        $userId = $user['id'];

        $modo = strtolower($request->query('modo', ''));
        $role = strtolower($request->query('role', ''));

        // Validação do modo
        if (!$modo || !in_array($modo, ['solo', 'grupo', 'mestre'])) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um modo válido.');
        }

        // Se for grupo, exige cargo
        if ($modo === 'grupo' && !$role) {
            return redirect()->route('modosimulador')->with('erro', 'Escolha um cargo.');
        }

        // Configurar dados do mapa (sem totens fixos; usuário adiciona via painel de fichas)
        $gridSize = 50;
        $totems = [];

        $personagens = Personagem::where('user_id', $userId)->get();
        $criaturas = Criatura::where('user_id', $userId)->get();
        $equipamentos = Equipamento::where('user_id', $userId)->get();
        $magias = Magia::where('user_id', $userId)->get();
        $habilidades = Habilidade::where('user_id', $userId)->get();
        $cenarios = Cenario::where('user_id', $userId)->get();

        $mapasBiblioteca = $cenarios
            ->filter(fn ($cenario) => !empty($cenario->imagem_valor))
            ->map(function ($cenario) {
                $src = null;

                if ($cenario->imagem_tipo === 'arquivo') {
                    $src = Storage::url($cenario->imagem_valor);
                }

                if ($cenario->imagem_tipo === 'url') {
                    $src = $cenario->imagem_valor;
                }

                if (!$src) {
                    return null;
                }

                return [
                    'name' => $cenario->nome ?: 'Mapa sem nome',
                    'origin' => 'biblioteca',
                    'src' => $src,
                    'thumb' => $src,
                    'description' => $cenario->ambientacao ?: ($cenario->tipo ?: 'Mapa importado da biblioteca'),
                ];
            })
            ->filter()
            ->values();

        $manualDir = public_path('images');
        $manualFiles = collect();

        if (File::isDirectory($manualDir)) {
            $manualFiles = collect(File::files($manualDir))
                ->filter(function ($file) {
                    return in_array(strtolower($file->getExtension()), ['jpg', 'jpeg', 'png', 'webp'], true);
                })
                ->filter(function ($file) {
                    $name = strtolower(pathinfo($file->getFilename(), PATHINFO_FILENAME));
                    $blocked = ['player', 'enemy', 'favicon', 'logo', 'icon', 'avatar'];

                    foreach ($blocked as $token) {
                        if (str_contains($name, $token)) {
                            return false;
                        }
                    }

                    return true;
                })
                ->values();
        }

        $mapasManual = $manualFiles
            ->map(function ($file) {
                $filename = $file->getFilename();

                return [
                    'name' => Str::title(str_replace(['-', '_'], ' ', pathinfo($filename, PATHINFO_FILENAME))),
                    'origin' => 'manual',
                    'src' => asset('images/' . $filename),
                    'thumb' => asset('images/' . $filename),
                    'description' => 'Mapa disponível localmente no manual.',
                ];
            })
            ->values();

        if ($mapasManual->isEmpty()) {
            $mapasManual = collect([
                [
                    'name' => 'Mapa Principal',
                    'origin' => 'manual',
                    'src' => asset('images/map.jpg'),
                    'thumb' => asset('images/map.jpg'),
                    'description' => 'Mapa padrão do sistema.',
                ],
            ]);
        }

        // Passa os dados para a view do simulador
        return view('pagina de simulador.index', compact(
            'modo',
            'role',
            'gridSize',
            'totems',
            'personagens',
            'criaturas',
            'equipamentos',
            'magias',
            'habilidades',
            'cenarios',
            'mapasBiblioteca',
            'mapasManual'
        ));
    }

    // Rota direta para modo mestre
    public function mestre()
    {
        return $this->simulador(new Request(['modo' => 'mestre']));
    }

    // Página da ficha do simulador
    public function ficha()
    {
        $user = session('user');
        if (!$user) {
            return redirect()->route('login')->with('erro', 'Você precisa estar logado para acessar a ficha.');
        }

        // Dados de exemplo para a ficha (você pode buscar do banco de dados depois)
        $personagem = (object) [
            'avatar_url' => 'https://i.pinimg.com/736x/2b/8e/26/2b8e26f11887ff53dc7e91c41924a411.jpg',
            'nome' => 'Ashlynn',
            'raca' => 'Elfa',
            'classe' => 'Feiticeira',
            'nivel' => '11',
            'xp' => '12.068 / 15.000',
            'tendencia' => 'Neutra Boa',
            'antecedente' => 'Sábia',
            'forca' => '10',
            'forca_mod' => '+0',
            'destreza' => '14',
            'destreza_mod' => '+2',
            'constituicao' => '16',
            'constituicao_mod' => '+3',
            'inteligencia' => '12',
            'inteligencia_mod' => '+1',
            'sabedoria' => '15',
            'sabedoria_mod' => '+2',
            'carisma' => '18',
            'carisma_mod' => '+4',
            'ca' => '16',
            'iniciativa' => '+2',
            'deslocamento' => '9m',
            'hp_atual' => '68',
            'hp_maximo' => '74',
            'dados_vida' => '11d6',
            'pv_temporario' => '8',
            'proficiencia' => '+4',
            'percepcao' => '14',
            'tracos' => '',
            'anotacoes' => '',
            'pontos_feiticaria' => '6',
            'metamagia' => 'Potencializar / Distorcer'
        ];

        $pericias = [];
        $equipados = [];
        $inventario = [];
        $peso_total = '25.7';

        return view('pagina de simulador.pagina de ficha.index', compact('personagem', 'pericias', 'equipados', 'inventario', 'peso_total'));
    }
}
