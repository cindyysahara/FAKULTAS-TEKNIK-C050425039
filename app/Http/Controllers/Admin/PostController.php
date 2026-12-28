<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\PostRequest;
use App\Models\Post;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;

class PostController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        $posts = Post::query()
            ->with('user')
            ->latest('id')
            ->paginate(10);

        return view('admin.posts.index', [
            'posts' => $posts,
        ]);
    }

    public function create(): View
    {
        return view('admin.posts.create', [
            'post' => new Post(),
        ]);
    }

    public function store(PostRequest $request): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data['user_id'] = $request->user()->id;
        $data = array_merge($data, $this->handleImageField($request, 'image', 'remove_image', null, 'posts'));

        Post::query()->create($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita berhasil ditambahkan.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', [
            'post' => $post,
        ]);
    }

    public function update(PostRequest $request, Post $post): RedirectResponse
    {
        $data = Arr::except($request->validated(), ['image', 'remove_image']);
        $data = array_merge($data, $this->handleImageField($request, 'image', 'remove_image', $post->image, 'posts'));

        $post->update($data);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita berhasil diperbarui.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $image = $post->image;
        $post->delete();

        $this->deleteStoredImage($image);

        return redirect()
            ->route('admin.posts.index')
            ->with('status', 'Berita berhasil dihapus.');
    }
}
