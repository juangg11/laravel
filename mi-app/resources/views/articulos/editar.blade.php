@extends('master')

@section('title', 'Editar: ' . $article->title)

@section('content')
    <h1>Editar Artículo</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('articles.update', $article->id) }}" method="POST" class="form">
        @csrf
        @method('PUT')
        
        <div class="form-group">
            <label for="title">Título:</label>
            <input type="text" name="title" id="title" value="{{ old('title', $article->title) }}" class="form-control @error('title') is-invalid @enderror" required>
            @error('title')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="date">Fecha:</label>
            <input type="date" name="date" id="date" value="{{ old('date', $article->date) }}" class="form-control @error('date') is-invalid @enderror" required>
            @error('date')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="cuerpo">Contenido:</label>
            <textarea name="cuerpo" id="cuerpo" rows="5" class="form-control @error('cuerpo') is-invalid @enderror" required>{{ old('cuerpo', $article->cuerpo) }}</textarea>
            @error('cuerpo')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Guardar cambios</button>
            <a href="{{ route('articles.show', $article->id) }}" class="btn">Cancelar</a>
        </div>
    </form>
@endsection
