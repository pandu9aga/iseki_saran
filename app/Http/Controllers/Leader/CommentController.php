<?php

namespace App\Http\Controllers\Leader;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function index()
    {
        $page = 'comment';
        $Id_User = session('Id_User');
        $user = User::find($Id_User);
        $comments = Comment::orderBy('id', 'asc')->get();

        return view('leaders.comments.index', compact('page', 'user', 'comments'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'text' => 'required|string|max:255',
        ]);

        Comment::create([
            'text' => $request->text,
        ]);

        return redirect()->route('leader.comment.index')->with('success', 'Komentar berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'text' => 'required|string|max:255',
        ]);

        $comment = Comment::findOrFail($id);
        $comment->update([
            'text' => $request->text,
        ]);

        return redirect()->route('leader.comment.index')->with('success', 'Komentar berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $comment = Comment::findOrFail($id);
        $comment->delete();

        return redirect()->route('leader.comment.index')->with('success', 'Komentar berhasil dihapus.');
    }
}
