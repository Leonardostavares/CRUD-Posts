    <!DOCTYPE html>
<html lang="pt-br">
<head>
    <title>Relatório de Posts por Categoria</title>
</head>
<body>
    <h1>📊 Relatório: Posts por Categoria</h1>
    <a href="{{ route('posts.index') }}">← Voltar para o Painel</a>
    
    <hr>

    @if($postsPerCategory->isEmpty())
        <p>Não há posts ou categorias para gerar este relatório.</p>
    @else
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Categoria</th>
                    <th>Total de Posts</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($postsPerCategory as $report)
                    <tr>
                        <td>{{ $report->category_name }}</td>
                        <td>{{ $report->post_count }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>