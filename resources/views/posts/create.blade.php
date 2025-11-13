@extends('main')

@section('content')

<div class="container mt-4"> 
    <h1 class="mb-4">Criar Novo Post</h1>

    @if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <p>Por favor, corrija os erros no formulário:</p>
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <form action="{{ route(name: 'posts.store') }}" method="POST">
        @csrf()

        <div class="mb-3">
            <label for="title" class="form-label">Título:</label>
            <input type="text" id="title" name="title" required class="form-control" value="{{ old('title') }}">
            @error('title')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category_id" class="form-label">Categoria:</label>
            <select name="category_id" id="category_id" class="form-select" required>
                <option value="">Selecione uma categoria</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
             @error('category_id')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="author" class="form-label">Autor:</label>
            <input type="text" id="author" name="author" required class="form-control" value="{{ old('author') }}">
             @error('author')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="text" class="form-label">Post:</label>
            <textarea id="text" name="text" required class="form-control" rows="5">{{ old('text') }}</textarea>
             @error('text')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="published_at" class="form-label">Publicado em:</label>
            <input type="datetime-local" id="published_at" name="published_at" class="form-control" value="{{ old('published_at') }}">
             @error('published_at')
                <div class="text-danger mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save"></i> Salvar Post 
            </button>
            </div>
    </form>
</div>

@endsection