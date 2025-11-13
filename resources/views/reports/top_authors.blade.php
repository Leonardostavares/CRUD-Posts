<!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Relatório: Top Autores</title>
</head>
<body>
    <h1>⭐ Relatório: Top Autores</h1>
    <a href="{{ route('posts.index') }}">← Voltar para o Painel</a>
    
    <hr>

    @if($topAuthors->isEmpty())
        <p>Não há posts para gerar a lista de autores.</p>
    @else
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Autor</th>
                    <th>Total de Posts</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($topAuthors as $report)
                    <tr>
                        <td>{{ $report->author_name }}</td>
                        <td>{{ $report->post_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>