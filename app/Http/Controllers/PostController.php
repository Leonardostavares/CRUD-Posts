<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Exception;
class PostController extends Controller
{
    public function index()
    {

        $posts = DB::table('posts')
            ->select(
                'posts.id',
                'posts.title',
                'categories.name as category_name',
                'users.name as author_name',
                'posts.published_at'
            )
            ->join('users', 'posts.user_id', '=', 'users.id')
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->orderBy('posts.published_at', 'desc')
            ->get();

        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        $categories = DB::table('categories')->select('id', 'name')->orderBy('name')->get();
        return view('posts.create', compact('categories'));
    }

    //Funcao recebe um formulario via request e armazena no banco de dados
    public function store(Request $request)
    {

        try {
            $validated = $request->validate([
                'title' => 'required|min:3',
                'text' => 'required',
                'category_id' => ['required', Rule::exists('categories', 'id')],
                'published_at' => 'nullable|date|before_or_equal:now',]);

            $user_id = 1;

            DB::table('posts')->insert([
                'user_id' => $user_id,
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'text' => $validated['text'],
                'published_at' => $validated['published_at'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            return redirect()->route('posts.index')->with('success', 'Post criado com sucesso!');
        } catch (\Throwable $th) {

            Log::error('Erro ao criar post: ' . $th->getMessage());
            return redirect()->route('posts.index')->with('error', 'Erro ao criar post.');
        }
    }

    public function edit(string $id)

    {
        $post = DB::table('posts')->where('id', $id)->first();
        if (!$post) {
            abort(404);
        }
        $categories = DB::table('categories')->select('id', 'name')->orderBy('name')->get();
        return view('posts.edit', compact('post', 'categories'));
    }

    public function show(string $id)
    {
        $post = DB::table('posts')
            ->select(
                'posts.id',
                'posts.title',
                'posts.text',
                'categories.name as category_name',
                'users.name as author_name',
                'posts.published_at'
            )
            ->join('users', 'posts.user_id', '=', 'users.id')
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->where('posts.id', $id)
            ->first();
        return view('posts.show', compact('post'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|min:3',
            'text' => 'required',
            'category_id' => 'required|exists:categories,id',
            'published_at' => 'nullable|date',
        ]);

        DB::table('posts')->where('id', $id)->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'text' => $validated['text'],
            'published_at' => $validated['published_at'],
            'updated_at' => now(),
        ]);

        return redirect()->route('posts.index')->with('success', 'Post atualizado com sucesso!');
    }

    public function destroy(string $id)
    {
        $deleted = DB::table('posts')->where('id', $id)->delete();

        if (!$deleted) {
            return redirect()->route('posts.index')->with('error', 'Post não encontrado.');
        }

        return redirect()->route('posts.index')->with('success', 'Post excluído com sucesso!');
    }


    public function bulkDelete(Request $request)
    {
        // 1. Pega a lista de IDs
        $postIds = $request->input('post_ids', []);

        if (empty($postIds)) {
            return redirect()->route('posts.index')->with('error', 'Nenhum post selecionado para exclusão.');
        }
        try {
            DB::transaction(function () use ($postIds) {
                DB::table('posts')->whereIn('id', $postIds)->delete();
            });

            return redirect()->route('posts.index')->with('success', count($postIds) . ' posts excluídos com sucesso!');
        } catch (Exception $e) {
            return back()->with('error', 'A exclusão em massa falhou (pode haver posts com comentários, etc.). Nenhuma alteração foi salva.');
        }
    }
}
