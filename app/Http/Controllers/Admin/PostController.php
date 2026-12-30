<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->with('user')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        $post = new Post;

        return view('admin.posts.create', compact('post'));
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $data = [
            'user_id' => $request->user()->id,
            'title' => $validated['title'],
            'body' => $validated['body'],
            'video_url' => $validated['video_url'] ?? null,
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('posts/images', 'public');
        }

        if ($request->hasFile('video')) {
            $data['video_path'] = $request->file('video')->store('posts/videos', 'public');
            $data['video_url'] = null;
        }

        Post::create($data);

        return redirect()->route('admin.posts.index')->with('status', __('ui.flash.post_created'));
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $validated = $request->validated();

        $data = [
            'title' => $validated['title'],
            'body' => $validated['body'],
            'is_published' => $request->boolean('is_published'),
        ];

        $videoUploaded = $request->hasFile('video');

        if ($request->hasFile('image')) {
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            $data['image_path'] = $request->file('image')->store('posts/images', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($post->image_path) {
                Storage::disk('public')->delete($post->image_path);
            }
            $data['image_path'] = null;
        }

        if ($videoUploaded) {
            if ($post->video_path) {
                Storage::disk('public')->delete($post->video_path);
            }
            $data['video_path'] = $request->file('video')->store('posts/videos', 'public');
            $data['video_url'] = null;
        } else {
            if ($request->boolean('remove_video') && $post->video_path) {
                Storage::disk('public')->delete($post->video_path);
                $data['video_path'] = null;
            }
            $data['video_url'] = $validated['video_url'] ?? null;
        }

        $post->update($data);

        return redirect()->route('admin.posts.index')->with('status', __('ui.flash.post_updated'));
    }

    public function destroy(Post $post): RedirectResponse
    {
        $post->delete();

        return redirect()->route('admin.posts.index')->with('status', __('ui.flash.post_deleted'));
    }
}
