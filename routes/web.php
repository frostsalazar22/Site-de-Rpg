<?php

use Illuminate\Support\Facades\Route;

// Controllers de Entidades (pasta entidades/)
use App\Http\Controllers\entidades\CriaturaController;
use App\Http\Controllers\entidades\EquipamentoController;
use App\Http\Controllers\entidades\MagiaController;
use App\Http\Controllers\entidades\HabilidadeController;
use App\Http\Controllers\entidades\CenarioController;
use App\Http\Controllers\entidades\PersonagemController;

// Controllers Gerais
use App\Http\Controllers\ExportSeederController;
use App\Http\Controllers\SeederExecController;
use App\Http\Controllers\OpcoesController;
use App\Http\Controllers\PaginasInfoController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SimuladorController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\BibliotecaController;
use App\Http\Controllers\FichaOfflineController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\PreferencesController;
use App\Http\Controllers\PresenceController;






// ========================================
// PÁGINAS DE INFORMAÇÃO (Landing Page)
// ========================================
Route::get('/', [PaginasInfoController::class, 'informacoes'])->name('informacoes');
Route::get('/info/autores', [PaginasInfoController::class, 'autores'])->name('info.autores');

// ========================================
// FICHA OFFLINE (Serviços)
// ========================================
Route::get('/ficha-offline', [FichaOfflineController::class, 'index'])->name('fichaoffline');
Route::post('/ficha-offline/export', [FichaOfflineController::class, 'export'])->name('fichaoffline.export');

// ========================================
// AUTENTICAÇÃO (Login/Registro/2FA/Recuperação)
// ========================================

// Páginas de autenticação
Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::get('/recover', [AuthController::class, 'recover'])->name('recover');

// Processamento de login/registro
Route::post('/login', [AuthController::class, 'handleLogin'])->name('login.submit');
Route::post('/register', [AuthController::class, 'handleRegister'])->name('register.step1');
Route::post('/recover', [AuthController::class, 'handleRecover'])->name('recover.submit');

// 2FA - Setup e confirmação
Route::get('/2fa/setup', [AuthController::class, 'show2FASetup'])->name('setup.2fa');
Route::post('/2fa/setup/confirm', [AuthController::class, 'confirm2FA'])->name('register.2fa.confirm');

// 2FA - Verificação no login
Route::get('/2fa/verify', [AuthController::class, 'show2FA'])->name('verify.2fa');
Route::post('/2fa/verify', [AuthController::class, 'verify2FA'])->name('verify.2fa.submit');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/preferencias/tema', [PreferencesController::class, 'toggleTheme'])->name('preferences.theme');




// ========================================
// PÁGINAS INTERNAS (Menu Principal)
// ========================================
Route::get('/opcoes', [OpcoesController::class, 'index'])->name('opcoes');

// Biblioteca
Route::get('/biblioteca', [BibliotecaController::class, 'index'])->name('biblioteca.home');

// Rotas de Navegação da Biblioteca
Route::prefix('biblioteca')->name('biblioteca.')->group(function () {
    // Rotas específicas PRIMEIRO (evita captura indevida)
    Route::get('{tipo}/criar', [BibliotecaController::class, 'create'])->name('create');
    Route::get('{tipo}/lista', [BibliotecaController::class, 'lista'])->name('lista');
    Route::get('{tipo}/{id}/editar', [BibliotecaController::class, 'edit'])->name('edit');
    
    // Rotas genéricas POR ÚLTIMO
    Route::get('{tipo}/{id}', [BibliotecaController::class, 'show'])->name('show');
});




// ========================================
// SIMULADOR
// ========================================
Route::get('/modosimulador', function () {
    return view()->file(resource_path('views/pagina de modosimulador/index.blade.php'));
})->name('modosimulador');

Route::get('/sessao', [SimuladorController::class, 'session'])->name('session.select');
Route::get('/arena', [SimuladorController::class, 'index'])->name('arena.index');
Route::post('/arena/session-code', [SimuladorController::class, 'rememberSessionCode'])->name('arena.session-code');
Route::get('/arena/ficha-pessoal', [\App\Http\Controllers\ArenaPersonalSheetController::class, 'index'])->name('arena.sheet');
Route::get('/arena/ficha-pessoal/dados', [\App\Http\Controllers\ArenaPersonalSheetController::class, 'show'])->name('arena.sheet.data');
Route::post('/arena/ficha-pessoal/acoes', [\App\Http\Controllers\ArenaPersonalSheetController::class, 'command'])->name('arena.sheet.command');

// Aliases mantidos para links da versão anterior do seletor de modos.
Route::get('/simulador', [SimuladorController::class, 'index'])->name('simulador');
Route::get('/simulador/mestre', function () {
    return redirect()->route('arena.index', ['role' => 'master']);
})->name('simulador.mestre');

Route::get('/presenca/salas', [PresenceController::class, 'rooms'])->name('presence.rooms');
Route::post('/arena/rooms', [\App\Http\Controllers\ArenaRoomController::class, 'create'])->name('arena.rooms.create');
Route::post('/arena/rooms/join', [\App\Http\Controllers\ArenaRoomController::class, 'join'])->middleware('throttle:20,1')->name('arena.rooms.join');
Route::post('/arena/rooms/character', [\App\Http\Controllers\ArenaRoomController::class, 'selectCharacter'])->name('arena.rooms.character');
Route::get('/arena/rooms/characters', [\App\Http\Controllers\ArenaRoomController::class, 'characters'])->name('arena.rooms.characters');
Route::get('/arena/board', [\App\Http\Controllers\ArenaBoardController::class, 'show'])->name('arena.board');
Route::post('/arena/board', [\App\Http\Controllers\ArenaBoardController::class, 'command']);
Route::post('/presenca/heartbeat', [PresenceController::class, 'heartbeat'])->name('presence.heartbeat');
Route::post('/presenca/leave', [PresenceController::class, 'leave'])->name('presence.leave');

// ========================================
// PERFIL DO USUÁRIO
// ========================================
Route::get('/perfil', [PerfilController::class, 'index'])->name('perfil');
Route::post('/perfil/atualizar', [PerfilController::class, 'update'])->name('perfil.update');
Route::post('/perfil/senha', [PerfilController::class, 'updatePassword'])->name('perfil.password.update');

// ========================================
// PREFERÊNCIAS DO USUÁRIO
// ========================================
Route::post('/user/preferences', [PreferencesController::class, 'update'])->name('user.preferences.update');

// ========================================
// RESOURCES (CRUD das Entidades)
// ========================================
Route::resource('criaturas', CriaturaController::class)->except(['show', 'create', 'edit']);
Route::resource('equipamentos', EquipamentoController::class)->except(['show', 'create', 'edit']);
Route::resource('magias', MagiaController::class)->except(['show', 'create', 'edit']);
Route::resource('habilidades', HabilidadeController::class)->except(['show', 'create', 'edit']);
Route::resource('cenarios', CenarioController::class)->except(['show', 'create', 'edit']);
Route::resource('personagens', PersonagemController::class)->except(['show', 'create', 'edit'])->parameters(['personagens' => 'personagem']);

// ========================================
// EXPORTAÇÃO PDF
// ========================================
Route::get('/criaturas/{criatura}/exportar-pdf', [PdfController::class, 'exportarCriatura'])->name('criaturas.exportar.pdf');
Route::get('/cenarios/{cenario}/exportar-pdf', [PdfController::class, 'exportarCenario'])->name('cenarios.exportar.pdf');
Route::get('/equipamentos/{equipamento}/exportar-pdf', [PdfController::class, 'exportarEquipamento'])->name('equipamentos.exportar.pdf');
Route::get('/habilidades/{habilidade}/exportar-pdf', [PdfController::class, 'exportarHabilidade'])->name('habilidades.exportar.pdf');
Route::get('/magias/{magia}/exportar-pdf', [PdfController::class, 'exportarMagia'])->name('magias.exportar.pdf');
Route::get('/personagens/{personagem}/exportar-pdf', [PdfController::class, 'exportarPersonagem'])->name('personagens.exportar.pdf');

// ========================================
// PREVIEW PDF (Debug)
// ========================================
Route::get('/pdf/preview/criatura/{criatura}', [PdfController::class, 'previewCriatura'])->name('pdf.preview.criatura');
Route::get('/pdf/preview/cenario/{cenario}', [PdfController::class, 'previewCenario'])->name('pdf.preview.cenario');
Route::get('/pdf/preview/equipamento/{equipamento}', [PdfController::class, 'previewEquipamento'])->name('pdf.preview.equipamento');
Route::get('/pdf/preview/habilidade/{habilidade}', [PdfController::class, 'previewHabilidade'])->name('pdf.preview.habilidade');
Route::get('/pdf/preview/magia/{magia}', [PdfController::class, 'previewMagia'])->name('pdf.preview.magia');
Route::get('/pdf/preview/personagem/{personagem}', [PdfController::class, 'previewPersonagem'])->name('pdf.preview.personagem');

// Rota de teste: Gera PDF simples para verificar se Browsershot funciona
Route::get('/test-pdf-simple', function() {
    $html = '<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <style>
        * { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        body { 
            background: #000; 
            color: #fff; 
            padding: 40px;
            font-family: Arial, sans-serif;
        }
        .box { 
            background: #222; 
            border: 3px solid #4a647c; 
            padding: 20px; 
            margin: 20px 0;
        }
        h1 { color: #c9a961; }
    </style>
</head>
<body>
    <h1>Teste de PDF com Browsershot</h1>
    <div class="box">
        <p>Se você está vendo fundos pretos/cinzas e bordas azuis, o CSS está funcionando!</p>
        <p>Background desta caixa: #222</p>
        <p>Borda: #4a647c (azul-acinzentado)</p>
    </div>
</body>
</html>';
    
    $pdf = \Spatie\Browsershot\Browsershot::html($html)
        ->showBackground()
        ->delay(500)
        ->emulateMedia('screen')
        ->noSandbox()
        ->setOption('printBackground', true)
        ->pdf();
    
    return response($pdf, 200, [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="teste.pdf"'
    ]);
});

// Rota de debug: Mostra o HTML que será usado para gerar o PDF
Route::get('/debug-pdf-html/criatura/{id}', function($id) {
    $criatura = \App\Models\Criatura::findOrFail($id);
    
    $user = session('user');
    if (!$user || $criatura->user_id !== $user['id']) {
        abort(404);
    }
    
    // Resolve imagem
    $imageSrc = '';
    if ($criatura->imagem_valor) {
        if ($criatura->imagem_tipo === 'url') {
            $imageSrc = $criatura->imagem_valor;
        } else {
            $imagePath = storage_path('app/public/' . $criatura->imagem_valor);
            if (file_exists($imagePath)) {
                $imageData = base64_encode(file_get_contents($imagePath));
                $mimeType = mime_content_type($imagePath);
                $imageSrc = 'data:' . $mimeType . ';base64,' . $imageData;
            }
        }
    }
    
    $entityColor = '#d45d5d';
    
    // Renderiza a view e retorna o HTML puro
    return view('pdf.criatura', [
        'criatura'    => $criatura,
        'imageSrc'    => $imageSrc,
        'entityColor' => $entityColor,
    ]);
});

// Rotas de Backup/Histórico
Route::get('/historico/exportar', [ExportSeederController::class, 'exportar'])->name('historico.exportar');
Route::post('/historico/importar', [SeederExecController::class, 'importarSeeder'])->name('historico.importar');

// Rotas legadas (compatibilidade)
Route::post('/criatura/set-base', function (Illuminate\Http\Request $request) {
    session(['criatura_base' => $request->all()]);
    return response()->json(['status' => 'ok']);
});

Route::post('/criatura/clear-base', function () {
    session()->forget('criatura_base');
    return back();
});

// ========================================
// API ENDPOINTS (para GameStateManager)
// ========================================

// Retornar dados de personagem em JSON
Route::get('/api/personagens/{id}', function ($id) {
    $user = session('user');
    if (!$user) {
        return response()->json(['error' => 'Não autenticado'], 401);
    }

    $personagem = \App\Models\Personagem::where('id', $id)
        ->where('user_id', $user['id'])
        ->first();

    if (!$personagem) {
        return response()->json(['error' => 'Personagem não encontrado'], 404);
    }

    return response()->json([
        'id' => $personagem->id,
        'nome' => $personagem->nome,
        'classe' => $personagem->classe,
        'raca' => $personagem->raca,
        'nivel' => $personagem->nivel,
        'imagen' => $personagem->imagem_valor, // URL da imagem
        'forca' => $personagem->forca,
        'destreza' => $personagem->destreza,
        'constituicao' => $personagem->constituicao,
        'inteligencia' => $personagem->inteligencia,
        'sabedoria' => $personagem->sabedoria,
        'carisma' => $personagem->carisma,
        'hp' => $personagem->pontos_vida_atual,
        'maxHp' => $personagem->pontos_vida_max,
        'classe_armadura' => $personagem->classe_armadura,
        'habilidades_ativas' => $personagem->habilidades_ativas,
        'habilidades_passivas' => $personagem->habilidades_passivas,
        'magias_preparadas' => $personagem->magias_preparadas,
        'equipamentos_basicos' => $personagem->equipamentos_basicos,
        'itens_utilizaveis' => $personagem->itens_utilizaveis,
        'descricao' => $personagem->aparencia // Campo de descrição
    ]);
})->name('api.personagem');

// Retornar dados de criatura em JSON
Route::get('/api/criaturas/{id}', function ($id) {
    $user = session('user');
    if (!$user) {
        return response()->json(['error' => 'Não autenticado'], 401);
    }

    $criatura = \App\Models\Criatura::where('id', $id)
        ->where('user_id', $user['id'])
        ->first();

    if (!$criatura) {
        return response()->json(['error' => 'Criatura não encontrada'], 404);
    }

    return response()->json([
        'id' => $criatura->id,
        'nome' => $criatura->nome,
        'tipo' => $criatura->tipo,
        'imagen' => $criatura->imagem_valor,
        'for' => $criatura->for,
        'des' => $criatura->des,
        'con' => $criatura->con,
        'int' => $criatura->int,
        'sab' => $criatura->sab,
        'car' => $criatura->car,
        'ataques_comuns' => $criatura->ataques_comuns,
        'acoes_especiais' => $criatura->acoes_especiais,
        'descricao' => $criatura->aparencia
    ]);
})->name('api.criatura');

// Listar as fichas do usuário para o painel da Arena.
Route::get('/api/fichas-usuario', function () {
    $user = session('user');
    if (!$user) {
        return response()->json(['error' => 'Não autenticado'], 401);
    }

    $userId = $user['id'];

    return response()->json([
        'personagem' => \App\Models\Personagem::where('user_id', $userId)->get(),
        'criatura' => \App\Models\Criatura::where('user_id', $userId)->get(),
        'equipamento' => \App\Models\Equipamento::where('user_id', $userId)->get(),
    ]);
})->name('api.fichas.usuario');
