@extends('master')

@section('title', 'Crear Artículo')

@section('content')
    <h1>Crear Nuevo Artículo</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('articles.store') }}" method="POST" class="form">
        @csrf
        
        <div class="form-group">
            <label for="title">Título:</label>
            <input type="text" name="title" id="title" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required>
            @error('title')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="date">Fecha:</label>
            <input type="date" name="date" id="date" value="{{ old('date') }}" class="form-control @error('date') is-invalid @enderror" required>
            @error('date')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-group">
            <label for="cuerpo">Contenido:</label>
            <textarea name="cuerpo" id="cuerpo" rows="5" class="form-control @error('cuerpo') is-invalid @enderror" required>{{ old('cuerpo') }}</textarea>
            @error('cuerpo')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>
        
        <div class="form-actions">
            <button type="submit" class="btn btn-primary">Crear Artículo</button>
            <a href="{{ route('articles.index') }}" class="btn">Cancelar</a>
        </div>
    </form>
@endsection
