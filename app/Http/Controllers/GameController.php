<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Category;
use Illuminate\Http\Request;

class GameController extends Controller
{
    // views function
    public function game(){
        $games = Game::with('categories')->get();
        return view('game', ['games' => $games]);
    }

    public function addGame(){
        $categories = Category::all();
        return view('addGame', compact('categories'));
    }
    
    public function editGame($id){
        $game = Game::with('categories')->findOrFail($id);
        $categories = Category::all();
    return view('editGame', compact('game', 'categories'));
    }

    // submit function
    public function addGameSubmit(Request $request){
        $validate = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|exists:categories,id'
        ]);

        $game = Game::create([
            'title' => $validate['title'],
            'description' => $validate['description'] ?? null,
            'price' => $validate['price'],
        ]);

        $game->categories()->attach($validate['categories']);

        return redirect()->route('game')->with('success', 'Game has been added.');
    }

    public function editGameSubmit(Request $request, $id){
        $validate = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'categories' => 'required|array|exists:categories,id'
        ]);

        $game = Game::findOrFail($id);
        $game->update([
            'title' => $validate['title'],
            'description' => $validate['description'] ?? null,
            'price' => $validate['price'],
        ]);

        $game->categories()->sync($validate['categories']);

        return redirect()->route('game')->with('success', 'Game has been edited.');
    }

    public function deleteGame($id){
        $game = Game::findOrFail($id);
        $game->categories()->detach();
        $game->delete();
        return redirect()->route('game')->with('success', 'Game has been deleted.');
    }



}
