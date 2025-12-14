@extends('master')

@section('title', 'Todos los artículos')

@section('content')
    <h1>Todos los Artículos</h1>

    @auth
    <div class="mb-20">
        <a href="{{ route('articles.create') }}" class="btn btn-primary">Crear Nuevo Artículo</a>
    </div>
    @endauth

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Fecha</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($allArticles as $article)
                <tr>
                    <td>{{ $article->id }}</td>
                    <td>{{ $article->title }}</td>
                    <td>{{ $article->user->name}}</td>
                    <td>{{ $article->date }}</td>
                    <td>
                        <a href="{{ route('articles.show', $article->id) }}" class="btn btn-small">Ver</a>
                        @auth
                            @if($article->user_id === auth()->id())
                                <a href="{{ route('articles.edit', $article->id) }}" class="btn btn-small btn-warning">Editar</a>
                                <form action="{{ route('articles.destroy', $article->id) }}" method="POST" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-small btn-danger" onclick="return confirm('¿Estás seguro?')">Eliminar</button>
                                </form>
                            @endif
                        @endauth
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection