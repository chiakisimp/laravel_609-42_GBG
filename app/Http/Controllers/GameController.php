<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class GameController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $allowedPerPage = [5, 10, 15, 20];

        $perPage = (int) $request->query('per_page', 5);

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 5;
        }

        $games = Game::query()
            ->orderBy('id')
            ->paginate($perPage)
            ->withQueryString();

        return view('games', [
            'games' => $games,
            'perPage' => $perPage,
            'allowedPerPage' => $allowedPerPage,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        Gate::authorize('create-game');

        return view('game_create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        Gate::authorize('create-game');

        $validated = $request->validate([
            'white_name' => ['required', 'string', 'max:255'],
            'black_name' => ['required', 'string', 'max:255'],
            'start' => ['required', 'date'],
            'winner' => ['required', 'string', 'max:255'],
        ]);

        Game::create($validated);

        return redirect('/game')
            ->with('success', 'Партия успешно добавлена.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $game = Game::with('moves')->findOrFail($id);

        return view('game', [
            'game' => $game,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        Gate::authorize('edit-game');

        $game = Game::findOrFail($id);

        return view('game_edit', [
            'game' => $game,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        Gate::authorize('edit-game');

        $game = Game::findOrFail($id);

        $validated = $request->validate([
            'white_name' => ['required', 'string', 'max:255'],
            'black_name' => ['required', 'string', 'max:255'],
            'start' => ['required', 'date'],
            'winner' => ['required', 'string', 'max:255'],
        ]);

        $game->update($validated);

        return redirect('/game')
            ->with('success', 'Партия успешно обновлена.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Gate::authorize('delete-game');

        $game = Game::findOrFail($id);
        $game->delete();

        return redirect('/game')
            ->with('success', 'Партия успешно удалена.');
    }
}
