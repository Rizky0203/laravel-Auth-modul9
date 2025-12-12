<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests; // Penting untuk Policy

class PostController extends Controller
{
    use AuthorizesRequests; // Aktifkan fitur otorisasi

    // 1. Tampilkan semua post
    public function index()
    {
        return response()->json(Post::with('user:id,name')->get());
    }

    // 2. Buat post baru
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
        ]);

        // Simpan post otomatis dengan ID user yang sedang login
        $post = Auth::user()->posts()->create([
            'title' => $request->title,
            'content' => $request->content,
        ]);

        return response()->json($post, 201);
    }

    // 3. Tampilkan detail 1 post
    public function show(Post $post)
    {
        return response()->json($post->load('user:id,name'));
    }

    // 4. Update post (Dilindungi Policy)
    public function update(Request $request, Post $post)
    {
        // Cek apakah user berhak update?
        $this->authorize('update', $post);

        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required',
        ]);

        $post->update($request->all());

        return response()->json([
            'message' => 'Post updated successfully',
            'data' => $post
        ]);
    }

    // 5. Hapus post (Dilindungi Policy)
    public function destroy(Post $post)
    {
        // Cek apakah user berhak hapus? (Pemilik atau Admin)
        $this->authorize('delete', $post);

        $post->delete();

        return response()->json(['message' => 'Post deleted successfully']);
    }
}