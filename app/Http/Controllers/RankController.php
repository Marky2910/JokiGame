<?php

namespace App\Http\Controllers;

use App\Models\Rank;
use App\Models\Game;
use Illuminate\Http\Request;

class RankController extends Controller
{
    public function index()
    {
        $ranks = Rank::with('game')->get();
        return view('admin.ranks.index', compact('ranks'));
    }

    public function create()
    {
        $games = Game::all();
        return view('admin.ranks.create', compact('games'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_id' => 'required',
            'name' => 'required',
            'order_level' => 'required|integer',
        ]);

        Rank::create($request->all());
        return redirect()->route('ranks.index')->with('success', 'Rank created');
    }

    public function edit(Rank $rank)
    {
        $games = Game::all();
        return view('admin.ranks.edit', compact('rank', 'games'));
    }

    public function update(Request $request, Rank $rank)
    {
        $request->validate([
            'game_id' => 'required',
            'name' => 'required',
            'order_level' => 'required|integer',
        ]);

        $rank->update($request->all());
        return redirect()->route('ranks.index')->with('success', 'Rank updated');
    }

    public function destroy(Rank $rank)
    {
        $rank->delete();
        return redirect()->route('ranks.index')->with('success', 'Rank deleted');
    }
}
