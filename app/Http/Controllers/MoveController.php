<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Move;
use App\Models\Square;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class MoveController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('moves', [
            'moves' => Move::with(['game', 'source', 'dest'])
                ->orderBy('game_id', 'asc')
                ->orderBy('time_since_start', 'asc')
                ->get()
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(int $gameId)
    {
        Gate::authorize('manage-moves');

        $game = Game::findOrFail($gameId);
        $squares = Square::orderBy('letter')->orderBy('digit')->get();

        return view('move_create', compact('game', 'squares'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, int $gameId)
    {
        Gate::authorize('manage-moves');

        $game = Game::findOrFail($gameId);

        $validated = $request->validate([
            'src_square_id' => ['required', 'exists:squares,id'],
            'dst_square_id' => ['required', 'exists:squares,id', 'different:src_square_id'],
            'color' => ['required', 'boolean'],
            'time_since_start' => ['required', 'integer', 'min:0'],
        ]);

        $game->moves()->create($validated);

        return redirect("/game/{$gameId}")
            ->with('success', 'Ход успешно добавлен.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(int $gameId, int $moveId)
    {
        Gate::authorize('manage-moves');

        $game = Game::findOrFail($gameId);
        $move = $game->moves()->findOrFail($moveId);
        $squares = Square::orderBy('letter')->orderBy('digit')->get();

        return view('move_edit', compact('game', 'move', 'squares'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, int $gameId, int $moveId)
    {
        Gate::authorize('manage-moves');

        $game = Game::findOrFail($gameId);
        $move = $game->moves()->findOrFail($moveId);

        $validated = $request->validate([
            'src_square_id' => ['required', 'exists:squares,id'],
            'dst_square_id' => ['required', 'exists:squares,id', 'different:src_square_id'],
            'color' => ['required', 'boolean'],
            'time_since_start' => ['required', 'integer', 'min:0'],
        ]);

        $move->update($validated);

        return redirect("/game/{$gameId}")
            ->with('success', 'Ход успешно обновлён.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $gameId, int $moveId)
    {
        Gate::authorize('manage-moves');

        $game = Game::findOrFail($gameId);
        $move = $game->moves()->findOrFail($moveId);

        $move->delete();

        return redirect("/game/{$gameId}")
            ->with('success', 'Ход успешно удалён.');
    }
}
