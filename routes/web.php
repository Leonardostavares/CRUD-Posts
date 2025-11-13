<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\DB;
Route::get('/', function () {

//    dd( User::query()->with('categories')->get()->toArray());
    return view('welcome');
});

Route::get('/posts' , [PostController::class, 'index'])->name('posts.index');

Route::get('/posts/create' , [PostController::class, 'create'])->name('posts.create');

Route::post('/posts' , [PostController::class, 'store'])->name('posts.store');

Route::get('/posts/{id}/edit' , [PostController::class, 'edit'])->name('posts.edit');

Route::put('/posts/{id}' , [PostController::class, 'update'])->name('posts.update');

Route::delete('/posts/{id}' , [PostController::class, 'destroy'])->name('posts.destroy');

Route::get('/posts/{id}' , [PostController::class, 'show'])->name('posts.show');

Route::get('/reports/post-per-category' , [ReportController::class, 'postPerCategory'])->name('reports.post-per-category');

Route::get('/reports/top-authors', [ReportController::class, 'topAuthors'])->name('reports.top-authors');

Route::post('/posts/bulk-delete', [PostController::class, 'bulkDelete'])->name('posts.bulkDelete');

Route::get('/validar-performance-post', function (): string {
    
    $userIdToTest = 1; // ID do seu usuário único
    
    // --- 1. INÍCIO DA MEDIÇÃO ---
    $startTime = microtime(true);

    // 2. CONSULTA CORRIGIDA: Usa o DB Facade para consultar a tabela 'posts'
    $posts = DB::table('posts')
                ->where('user_id', $userIdToTest)
                ->get(); 

    // --- 3. FIM DA MEDIÇÃO ---
    $endTime = microtime(true);
    
    // 4. Cálculo do Tempo e Formatação
    $executionTime = $endTime - $startTime;
    $formattedTime = number_format($executionTime, 6);

    return "<h2>🎯 Validação de Performance</h2>"
        . "<p>Consulta de Teste: `DB::table('posts')->where('user_id', 1)->get()`</p>"
        . "<p>Tempo de Execução: **{$formattedTime} segundos**</p>"
        . "<p>Posts Encontrados: " . $posts->count() . "</p>";
});