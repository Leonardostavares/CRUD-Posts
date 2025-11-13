<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
class ReportController extends Controller
{
    public function postPerCategory() {
        $postsPerCategory = DB::table ('posts')
            ->select('categories.name as category_name', DB::raw('COUNT(posts.id) as post_count'))
            ->join('categories', 'posts.category_id', '=', 'categories.id')
            ->groupBy('categories.name')
            ->orderBy('post_count', 'desc')
            ->get();

        return view('reports.posts_per_category', compact('postsPerCategory'));
    }

    public function topAuthors() {
        $topAuthors = DB::table('posts')
            ->select('users.name as author_name', DB::raw('COUNT(posts.id) as post_count'))
            ->join('users', 'posts.user_id', '=', 'users.id')
            ->groupBy('users.name')
            ->orderBy('post_count', 'desc')
            ->get();

        return view('reports.top_authors', compact('topAuthors'));
    }
}
