<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->published()
            ->with('user')
            ->withCount(['likes', 'comments'])
            ->latest()
            ->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function show(Request $request, Post $post): View
    {
        $isAdmin = $request->user()?->is_admin === true;

        if (! $post->is_published && ! $isAdmin) {
            abort(404);
        }

        $post->load(['user', 'comments' => fn ($query) => $query->with('user')->latest()]);
        $post->loadCount(['likes', 'comments']);

        $liked = false;

        if ($request->user()) {
            $liked = $post->likes()->where('user_id', $request->user()->id)->exists();
        } else {
            $liked = $post->likes()
                ->whereNull('user_id')
                ->where('ip_address', $request->ip())
                ->exists();
        }

        return view('blog.show', compact('post', 'liked'));
    }

    public function like(Request $request, Post $post): JsonResponse|RedirectResponse
    {
        if (! $post->is_published) {
            abort(404);
        }

        if ($request->user()) {
            $query = $post->likes()->where('user_id', $request->user()->id);
            $attributes = ['user_id' => $request->user()->id, 'ip_address' => null];
        } else {
            $query = $post->likes()->whereNull('user_id')->where('ip_address', $request->ip());
            $attributes = ['user_id' => null, 'ip_address' => $request->ip()];
        }

        $like = $query->first();

        if ($like) {
            $like->delete();
            $liked = false;
        } else {
            $post->likes()->create($attributes);
            $liked = true;
        }

        $likesCount = $post->likes()->count();

        if ($request->expectsJson()) {
            return response()->json([
                'liked' => $liked,
                'likes_count' => $likesCount,
            ]);
        }

        return back()->with('status', $liked ? __('ui.flash.liked') : __('ui.flash.like_removed'));
    }

    public function comment(StoreCommentRequest $request, Post $post): RedirectResponse
    {
        if (! $post->is_published) {
            abort(404);
        }

        $validated = $request->validated();

        $post->comments()->create([
            'user_id' => $request->user()?->id,
            'guest_name' => $request->user() ? null : $validated['guest_name'],
            'body' => $validated['body'],
        ]);

        return redirect()
            ->route('blog.show', $post)
            ->withFragment('comments')
            ->with('status', __('ui.flash.comment_posted'));
    }
}
