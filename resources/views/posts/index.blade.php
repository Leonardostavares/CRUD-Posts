@extends('main')

@section('content')

    <h1>Meus Posts</h1>

    <p>
        <a href="{{ route('posts.create') }}">Criar Novo Post</a>
    </p>

    <hr>

    <!-- Mensagens de Sessão (Sucesso/Erro) -->
    @if (session('success'))
        <div style="color: green; border: 1px solid green; padding: 10px; margin-bottom: 15px;">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div style="color: red; border: 1px solid red; padding: 10px; margin-bottom: 15px;">
            {{ session('error') }}
        </div>
    @endif


    <!-- Verifica se a lista de posts está vazia -->
    @if ($posts->isEmpty())
        <p>Nenhum post encontrado.</p>
    @else
        <!-- Se não estiver vazia, exibe a tabela -->
        <table border="1" cellpadding="5" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Título</th>
                    <th>Categoria</th>
                    <th>Autor</th>
                    <th>Publicado em</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <!-- Loop para exibir cada post -->
                @foreach ($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td>{{ $post->category_name }}</td>
                        <td>{{ $post->author_name }}</td>
                        <td>
                            <!-- Formata a data se ela existir -->
                            @if ($post->published_at)
                                {{ \Carbon\Carbon::parse($post->published_at)->format('d/m/Y H:i') }}
                            @else
                                Rascunho
                            @endif
                        </td>
                        <td>
                            <!-- Botões de Ação -->
                            
                            <!-- 1. Ver -->
                            <a href="{{ route('posts.show', $post->id) }}">Ver</a>
                            
                            <!-- 2. Editar -->
                            <a href="{{ route('posts.edit', $post->id) }}">Editar</a>

                            <!-- 3. Excluir (requer um formulário) -->
                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('Tem a certeza?');">
                                    Excluir
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

@endsection