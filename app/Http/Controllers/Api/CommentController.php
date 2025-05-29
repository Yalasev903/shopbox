<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    public function index($productId)
    {
        $comments = Comment::where('product_id', $productId)
            ->with('user:id,name')
            ->orderByDesc('created_at')
            ->get();
        return response()->json($comments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'comment' => 'required|string|max:1000',
        ]);
        $comment = Comment::create([
            'user_id' => Auth::id(),
            'product_id' => $validated['product_id'],
            'comment' => $validated['comment'],
        ]);
        return response()->json($comment, 201);
    }

    public function destroy(Comment $comment)
    {
        if (Auth::id() !== $comment->user_id) {
            return response()->json(['message' => 'Forbidden'], 403);
        }
        $comment->delete();
        return response()->json(['message' => 'Comment deleted']);
    }
}
