<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        return view('user', [
            'user' => User::all()->where('id', $id)->first()
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function profile()
    {
        $user = auth()->user();

        $games = $user->games()
            ->orderBy('start_time', 'desc')
            ->paginate(10);

        return view('user', compact('user', 'games'));
    }

    public function toggleFavorite(string $id)
    {
        $game = Game::findOrFail($id);
        $user = auth()->user();

        $isFavorite = $user->games()
            ->where('games.id', $game->id)
            ->exists();

        if ($isFavorite) {
            $user->games()->detach($game->id);

            return back()->with(
                'success',
                'Партия удалена из избранного.'
            );
        }

        $user->games()->syncWithoutDetaching([$game->id]);

        return back()->with(
            'success',
            'Партия добавлена в избранное.'
        );
    }
}
