@extends('main')

@section('content')

    <div style="max-width: 600px; margin: 20px auto; padding: 15px; border: 1px solid #ccc;">

        <!-- Título -->
        <h1>Editar Post: {{ $post->title }}</h1>
        
        <!-- Botão Voltar -->
        <p style="margin-bottom: 20px;">
            <a href="{{ route('posts.index') }}">Voltar</a>
        </p>

        <!-- Mensagens de Erro de Validação -->
        @if ($errors->any())
            <div style="color: red; padding: 10px; border: 1px solid red; margin-bottom: 10px;">
                Por favor, corrija os erros no formulário.
            </div>
        @endif

        <!-- 
          O Formulario de Edição
          action: Aponta para o método update, usando o ID do post.
          @method('PUT'): ESSENCIAL para chamar a função update().
        -->
        <form action="{{ route('posts.update', $post->id) }}" method="POST">
            @csrf
            @method('PUT')

            <!-- --------------------------- -->
            <!-- 1. CAMPO TÍTULO -->
            <!-- Preenche com o valor antigo (old) ou com o valor do $post. -->
            <div style="margin-bottom: 10px;">
                <label for="title">Título:</label>
                <input type="text" id="title" name="title" required
                       value="{{ old('title', $post->title) }}" style="width: 100%;">
            </div>

            <!-- --------------------------- -->
            <!-- 2. CAMPO CATEGORIA (SELECT) -->
            <div style="margin-bottom: 10px;">
                <label for="category_id">Categoria:</label>
                <select id="category_id" name="category_id" required style="width: 100%;">
                    <option value="">-- Selecione --</option>
                    
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" 
                            
                            <!-- Lógica para manter a categoria selecionada: -->
                            {{ old('category_id', $post->category_id) == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <!-- --------------------------- -->
            <!-- 3. CAMPO CONTEÚDO (TEXTAREA) -->
            <div style="margin-bottom: 10px;">
                <label for="text">Conteúdo:</label>
                <!-- Preenche com old() ou com o conteúdo do $post -->
                <textarea id="text" name="text" rows="8" required style="width: 100%;">{{ 
                          old('text', $post->text) 
                          }}</textarea>
            </div>

            <!-- --------------------------- -->
            <!-- 4. CAMPO DATA -->
            <div style="margin-bottom: 20px;">
                <label for="published_at">Publicado em:</label>
                
                @php
                    // Formata a data para o formato HTML esperado por datetime-local
                    $publishedAtValue = $post->published_at 
                        ? \Carbon\Carbon::parse($post->published_at)->format('Y-m-d\TH:i') 
                        : '';
                @endphp
                
                <input type="datetime-local" id="published_at" name="published_at" 
                       value="{{ old('published_at', $publishedAtValue) }}" style="width: 100%;">
            </div>

            <!-- Botão Salvar -->
            <button type="submit" style="padding: 10px; background: blue; color: white; border: none; cursor: pointer;">
                Atualizar Post
            </button>
            
        </form>
    </div>

@endsection