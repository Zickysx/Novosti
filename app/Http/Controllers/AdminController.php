<?php
namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $users = User::with('role')->orderBy('name')->get();
        $articles = Article::with(['user', 'category'])->latest()->paginate(10);

        return view('admin', compact('users', 'articles'));
    }

    public function updateRole(Request $request, User $user)
    {
        abort_if($user->id === auth()->id(), 422, 'Нельзя изменить собственную роль.');

        $data = $request->validate([
            'role_id' => ['required', 'integer', 'exists:roles,id'],
        ]);

        $user->update(['role_id' => $data['role_id']]);
        return back()->with('success', 'Роль пользователя изменена.');
    }

    public function publish(Article $article)
    {
        $article->update(['is_published' => true]);
        return back()->with('success', 'Статья опубликована.');
    }

    public function unpublish(Article $article)
    {
        $article->update(['is_published' => false]);
        return back()->with('success', 'Публикация снята.');
    }

    public function destroy(Article $article)
    {
        $article->delete();
        return back()->with('success', 'Статья удалена.');
    }
}
