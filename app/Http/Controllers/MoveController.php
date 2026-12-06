<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Move;
use App\Models\Square;
use Illuminate\Http\Request;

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
    public function create()
    {
        return view('move_create', [
            'games' => Game::all(),
            'squares' => Square::all()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|integer|exists:games,id',
            'src_square_id' => 'required|integer|exists:squares,id',
            'dst_square_id' => 'required|integer|exists:squares,id',
            'time_since_start' => 'required|integer|min:0',
            'color' => 'required|boolean',
        ]);

        $move = new Move();
        $move->game_id = $validated['game_id'];
        $move->src_square_id = $validated['src_square_id'];
        $move->dst_square_id = $validated['dst_square_id'];
        $move->time_since_start = $validated['time_since_start'];
        $move->color = $validated['color'];

        $move->save();

        return redirect('/move');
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
    public function edit(string $id)
    {
        return view('move_edit', [
            'move' => Move::findOrFail($id),
            'games' => Game::all(),
            'squares' => Square::all()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'game_id' => 'required|integer|exists:games,id',
            'src_square_id' => 'required|integer|exists:squares,id',
            'dst_square_id' => 'required|integer|exists:squares,id',
            'time_since_start' => 'required|integer|min:0',
            'color' => 'required|boolean',
        ]);

        $move = Move::findOrFail($id);

        $move->game_id = $validated['game_id'];
        $move->src_square_id = $validated['src_square_id'];
        $move->dst_square_id = $validated['dst_square_id'];
        $move->time_since_start = $validated['time_since_start'];
        $move->color = $validated['color'];

        $move->save();

        return redirect('/move');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $move = Move::findOrFail($id);
        $move->delete();

        return redirect('/move');
    }
}
