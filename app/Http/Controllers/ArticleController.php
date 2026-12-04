<?php
namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('is_published', true)
            ->with(['category', 'user'])->latest()->paginate(8);

        return view('index', compact('articles'));
    }

    public function categories()
    {
        $categories = Category::withCount('articles')->orderBy('name')->get();
        return view('categories-list', compact('categories'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('journalist', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:30'],
            'category_id' => ['required', 'exists:categories,id'],
        ]);

        $data['user_id'] = $request->user()->id;
        $data['is_published'] = false;

        Article::create($data);

        return redirect('/journalist')->with('success', 'Статья отправлена администратору на проверку.');
    }

    public function showByCategory($categoryId)
    {
        $category = Category::findOrFail($categoryId);
        $articles = $category->articles()->where('is_published', true)
            ->with(['category', 'user'])->latest()->paginate(8);

        return view('category', compact('articles', 'category'));
    }

    public function destroy($id)
    {
        $article = Article::findOrFail($id);
        $user = auth()->user();

        abort_unless(
            $user->role?->name === 'admin' || ($user->role?->name === 'journalist' && $article->user_id === $user->id),
            403,
            'Вы можете удалять только собственные статьи, администратор — любые.'
        );

        $article->delete();
        return redirect('/')->with('success', 'Статья удалена.');
    }
}
