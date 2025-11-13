@extends('main')

@section('content')

    <!-- Voltar para a Lista -->
    <p>
        <a href="{{ route('posts.index') }}">Voltar para a Lista</a>
    </p>

    <!-- Título -->
    <h1>{{ $post->title }}</h1>

    <!-- Detalhes do Post -->
    <div>
        <p><strong>ID:</strong> {{ $post->id }}</p>
        <p><strong>Autor:</strong> {{ $post->author_name }}</p>
        <p><strong>Categoria:</strong> {{ $post->category_name }}</p>
        <p>
            <strong>Publicado em:</strong> 
            @if ($post->published_at)
                {{ \Carbon\Carbon::parse($post->published_at)->format('d/m/Y H:i') }}
            @else
                Rascunho
            @endif
        </p>
    </div>

    <hr>

    <!-- Conteúdo do Post -->
    <div>
        <!-- Exibe o texto com segurança e quebras de linha -->
        <p>{!! nl2br(e($post->text)) !!}</p>
    </div>

    <hr>

    <!-- Ações -->
    <div>
        <!-- Botão Editar -->
        <a href="{{ route('posts.edit', $post->id) }}">Editar</a>

        <!-- Formulário para Excluir (DELETE) -->
        <form action="{{ route('posts.destroy', $post->id) }}" method="POST" onsubmit="return confirm('Tem certeza que deseja excluir?');" style="display: inline;">
            @csrf
            @method('DELETE')
            <button type="submit">Excluir</button>
        </form>
    </div>

@endsection