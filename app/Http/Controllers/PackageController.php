<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Game;
use App\Models\Rank;
use Illuminate\Http\Request;

class PackageController extends Controller
{
    public function index()
    {
        $packages = Package::with(['game', 'rankStart', 'rankEnd'])->get();
        return view('admin.packages.index', compact('packages'));
    }

    public function create()
    {
        $games = Game::all();
        $ranks = Rank::all();
        return view('admin.packages.create', compact('games', 'ranks'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'game_id' => 'required',
            'name' => 'required',
            'price' => 'required|integer',
        ]);

        Package::create($request->all());
        return redirect()->route('packages.index')->with('success', 'Package created');
    }

    public function edit(Package $package)
    {
        $games = Game::all();
        $ranks = Rank::all();
        return view('admin.packages.edit', compact('package', 'games', 'ranks'));
    }

    public function update(Request $request, Package $package)
    {
        $package->update($request->all());
        return redirect()->route('packages.index')->with('success', 'Package updated');
    }

    public function destroy(Package $package)
    {
        $package->delete();
        return redirect()->route('packages.index')->with('success', 'Package deleted');
    }
}
