<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;

class ArticlesController extends Controller
{
    public function index()
    {
        $allArticles = Article::with('user')->get();
        return view("articulos.index", compact("allArticles"));
    }

    public function create()
    {
        return view("articulos.crear");
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'cuerpo' => 'required|string',
            'date' => 'required|date',
        ]);

        $article = new Article();
        $article->title = $request->title;
        $article->cuerpo = $request->cuerpo;
        $article->date = $request->date;
        $article->user_id = auth()->id();
        $article->save();

        return redirect()->route('articles.index');
    }

    public function show($id)
    {
        $article = Article::with('user')->findOrFail($id);
        return view("articulos.show", compact("article"));
    }

    public function edit($id)
    {
        $article = Article::findOrFail($id);
        
        // Solo el propietario puede editar
        if ($article->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para editar este artículo.');
        }
        
        return view("articulos.editar", compact("article"));
    }

    public function update(Request $request, $id)
    {
        $article = Article::findOrFail($id);
        
        // Solo el propietario puede actualizar
        if ($article->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para editar este artículo.');
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'cuerpo' => 'required|string',
            'date' => 'required|date',
        ]);

        $article->title = $request->title;
        $article->cuerpo = $request->cuerpo;
        $article->date = $request->date;
        $article->save();

        return redirect()->route('articles.show', $article->id);
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        
        // Solo el propietario puede eliminar
        if ($article->user_id !== auth()->id()) {
            abort(403, 'No tienes permiso para eliminar este artículo.');
        }
        
        $article->delete();

        return redirect()->route('articles.index');
    }
}
