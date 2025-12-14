@extends('master')

@section('content')
    <article class="article-detail">
        <h1>{{ $article->title }}</h1>
        
        <div class="article-meta">
            <p><strong>Autor:</strong> {{ $article->user->name ?? 'Sin autor' }}</p>
            <p><strong>Fecha:</strong> {{ $article->date }}</p>
        </div>
        
        <div class="article-body">
            <h3>Contenido:</h3>
            <p>{{ $article->cuerpo }}</p>
        </div>
        
        <div class="article-actions">
            <a href="{{ route('articles.index') }}" class="btn">Volver a la lista</a>
            @auth
                @if($article->user_id === auth()->id())
                    <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-warning">Editar</a>
                    <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                    </form>
                @endif
            @endauth
        </div>
    </article>
@endsection
