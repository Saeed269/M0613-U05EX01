<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class PostController extends Controller
{
    private string $apiUrl = 'https://jsonplaceholder.typicode.com/posts';

    public function index()
    {
        $response = Http::get($this->apiUrl);
        $posts = array_slice($response->json(), 0, 5);
        return view('posts.index', compact('posts'));
    }

    public function show(int $id)
    {
        $response = Http::get($this->apiUrl . '/' . $id);
        $post = $response->json();
        return view('posts.show', compact('post'));
    }

    public function store()
    {
        $response = Http::post($this->apiUrl, [
            'title'  => 'Post de prueba Laravel',
            'body'   => 'Contenido del post de prueba',
            'userId' => 1,
        ]);
        $post = $response->json();
        return view('posts.result', ['data' => $post, 'action' => 'POST']);
    }

    public function update(int $id)
    {
        $response = Http::put($this->apiUrl . '/' . $id, [
            'id'     => $id,
            'title'  => 'Título actualizado desde Laravel',
            'body'   => 'Cuerpo actualizado',
            'userId' => 1,
        ]);
        $post = $response->json();
        return view('posts.result', ['data' => $post, 'action' => 'PUT']);
    }

    public function destroy(int $id)
    {
        $response = Http::delete($this->apiUrl . '/' . $id);
        return view('posts.result', [
            'data'   => ['message' => 'Post ' . $id . ' eliminado correctamente'],
            'action' => 'DELETE',
        ]);
    }
}