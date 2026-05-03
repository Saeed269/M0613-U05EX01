<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use Illuminate\Support\Facades\Http;

class FavoriteController extends Controller
{
    private string $apiUrl = 'https://jsonplaceholder.typicode.com/posts';

    public function index()
    {
        $response = Http::get($this->apiUrl);
        $posts = array_slice($response->json(), 0, 10);
        $favoriteIds = Favorite::pluck('post_id')->toArray();
        return view('favorites.index', compact('posts', 'favoriteIds'));
    }

    public function store(int $postId)
    {
        $response = Http::get($this->apiUrl . '/' . $postId);
        $post = $response->json();

        $exists = Favorite::where('post_id', $postId)->exists();

        if (!$exists) {
            Favorite::create([
                'post_id' => $post['id'],
                'title'   => $post['title'],
                'body'    => $post['body'],
            ]);
        }

        return redirect()->route('favorites.index');
    }

    public function favorites()
    {
        $favorites = Favorite::all();
        return view('favorites.list', compact('favorites'));
    }

    public function destroy(int $postId)
    {
        Favorite::where('post_id', $postId)->delete();
        return redirect()->route('favorites.list');
    }
}