<?php

namespace App\Http\Controllers;

use App\Models\ArenaBoard;
use App\Models\ArenaPersonalSheet;
use App\Services\ArenaAccess;
use App\Services\ArenaPersonalSheets;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

final class ArenaPersonalSheetController extends Controller
{
    private function context(Request $request): ArenaBoard
    {
        abort_unless($request->session()->get('user.id'), 401, 'Entre na sua conta.');
        $data = $request->validate(['room' => 'nullable|uuid']);
        $query = ArenaBoard::query();
        if (!empty($data['room'])) $query->where('public_id', $data['room']);
        else $query->whereKey($request->session()->get('arena.active_board', 0));
        $board = $query->firstOrFail();
        abort_unless(app(ArenaAccess::class)->allowed($request, $board), 403, 'Entre nesta sala usando o código de acesso.');
        abort_if($board->master_user_id === (int) $request->session()->get('user.id'), 403, 'O mestre controla os inimigos no simulador e não possui ficha pessoal de jogador.');
        return $board;
    }

    public function index(Request $request, ArenaPersonalSheets $sheets)
    {
        if (!$request->session()->get('user.id')) return redirect()->route('login');
        $board = $this->context($request);
        $record = $sheets->current($request, $board);
        $sheet = $record ? $sheets->presentation($record, $board) : null;
        return response()->view('pagina de simulador.painel-iniciativa.ficha-pessoal', compact('board', 'sheet'))
            ->header('Cache-Control', 'private, no-store');
    }

    public function show(Request $request, ArenaPersonalSheets $sheets)
    {
        $board = $this->context($request);
        $record = $sheets->current($request, $board);
        return response()->json(['sheet' => $record ? $sheets->presentation($record, $board) : null])->header('Cache-Control', 'no-store');
    }

    public function command(Request $request, ArenaPersonalSheets $sheets)
    {
        $data = $request->validate(['sheet_id' => 'required|integer', 'version' => 'required|integer|min:0',
            'action' => ['required', Rule::in(['equip', 'store', 'consume', 'notes', 'hp', 'slot', 'reset_slots'])],
            'item_id' => 'required_if:action,equip,store,consume|string|max:50',
            'notes' => 'nullable|string|max:10000', 'traits' => 'nullable|string|max:10000',
            'value' => 'required_if:action,hp|integer|min:0|max:1000000', 'level' => 'required_if:action,slot|integer|min:1|max:20']);
        $board = $this->context($request);
        $current = $sheets->current($request, $board);
        abort_unless($current && $current->id === (int) $data['sheet_id'], 409, 'O personagem selecionado mudou. Recarregue a ficha.');
        $result = DB::transaction(function () use ($data, $board, $current, $sheets) {
            $sheet = ArenaPersonalSheet::whereKey($current->id)->lockForUpdate()->firstOrFail();
            abort_unless($sheet->version === (int) $data['version'], 409, 'A ficha mudou em outra aba. Atualize antes de repetir a ação.');
            $board = $board->fresh();
            abort_unless($sheets->authorized($board, (int) $sheet->user_id, $sheet->selection_key), 403, 'O controle desse personagem mudou.');
            $state = $sheet->state;
            $action = $data['action'];
            if (in_array($action, ['equip', 'store', 'consume'], true)) {
                $index = array_search($data['item_id'], array_column($state['items'], 'id'), true);
                abort_if($index === false, 422, 'Item não encontrado nesta ficha.');
                $item = &$state['items'][$index];
                abort_unless($item['quantity'] > 0, 422, 'Este item foi esgotado.');
                if ($action === 'consume') {
                    abort_unless($item['consumable'], 422, 'Este item não foi identificado como consumível.');
                    $item['quantity']--;
                    if (!$item['quantity']) $item['equipped'] = false;
                    $state['itemLog'][] = ['text' => 'Consumiu uma unidade de '.$item['name'], 'at' => now()->toIso8601String()];
                    $state['itemLog'] = array_slice($state['itemLog'], -50);
                } else $item['equipped'] = $action === 'equip';
                unset($item);
            } elseif ($action === 'notes') {
                $state['notes'] = $data['notes'] ?? '';
                $state['traits'] = $data['traits'] ?? '';
            } elseif ($action === 'hp') {
                $presentation = $sheets->presentation($sheet, $board);
                abort_if($presentation['maxHp'] === null, 422, 'A ficha de origem não informa o HP máximo.');
                abort_if($data['value'] > (int) $presentation['maxHp'], 422, 'O HP atual não pode superar o máximo.');
                $state['hp'] = (int) $data['value'];
                if ($presentation['linkedEntityId']) {
                    $boardState = $board->state;
                    $boardState['entities'][$presentation['linkedEntityId']]['hp'] = $state['hp'];
                    $saved = ArenaBoard::whereKey($board->id)->where('version', $board->version)->update([
                        'state' => json_encode($boardState, JSON_THROW_ON_ERROR), 'version' => $board->version + 1, 'updated_at' => now()]);
                    abort_unless($saved, 409, 'O mapa mudou durante a atualização do HP. Atualize e tente novamente.');
                    app(\App\Services\ArenaRoomRegistry::class)->sync($board->fresh());
                }
            } elseif ($action === 'slot') {
                $index = array_search((int) $data['level'], array_column($state['slots'], 'level'), true);
                abort_if($index === false, 422, 'Nível de magia indisponível.');
                abort_unless($state['slots'][$index]['used'] < $state['slots'][$index]['total'], 422, 'Nenhum espaço disponível neste nível.');
                $state['slots'][$index]['used']++;
            } elseif ($action === 'reset_slots') {
                foreach ($state['slots'] as &$slot) $slot['used'] = 0;
                unset($slot);
            }
            $saved = ArenaPersonalSheet::whereKey($sheet->id)->where('version', $sheet->version)->update([
                'state' => json_encode($state, JSON_THROW_ON_ERROR), 'version' => $sheet->version + 1, 'updated_at' => now()]);
            abort_unless($saved, 409, 'A ficha mudou em outra aba. Atualize e tente novamente.');
            return $sheet->fresh();
        }, 3);
        return response()->json(['sheet' => $sheets->presentation($result, $board->fresh())])->header('Cache-Control', 'no-store');
    }
}
