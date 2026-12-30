<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\ContactMessage;
use App\Models\Like;
use App\Models\Post;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'posts' => Post::count(),
            'comments' => Comment::count(),
            'likes' => Like::count(),
            'unread_messages' => ContactMessage::where('is_read', false)->count(),
        ];

        $recentPosts = Post::withCount(['likes', 'comments'])->latest()->take(5)->get();
        $recentMessages = ContactMessage::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPosts', 'recentMessages'));
    }
}
