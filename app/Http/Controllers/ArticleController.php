<?php

namespace App\Http\Controllers;

// use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\Request;

class ArticleController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth.checker:view_article')->only(['index', 'show']);
        $this->middleware('auth.checker:create_article')->only(['create', 'store']);
        $this->middleware('auth.checker:edit_article')->only(['edit', 'update']);
        $this->middleware('auth.checker:delete_article')->only(['destroy']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $articles = Article::orderBy('id', 'desc')->paginate(10);
        return view('articles.index', compact('articles'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('articles.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|unique:articles,title',
            'slug' => 'required|string|unique:articles,slug',
            'content' => 'required|string',
            'category' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $imageName = null;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('medias/images'), $imageName);
        }

        // You would typically save the article here, including the $imageName.
        // For example: Article::create([... 'image' => $imageName]);
        Article::create([
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'category_id' => $request->category,
            'image' => $imageName
        ]);
        return redirect()->route('article.index')->with('success', 'Article Created Successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $article = Article::findOrFail($id);
        return view('articles.show', compact('article'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $article = Article::findOrFail($id);
        $categories = Category::all();
        return view('articles.edit', compact('article', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $article = Article::findOrFail($id);

        $request->validate([
            'title' => 'required|string|unique:articles,title,' . $id,
            'slug' => 'required|string|unique:articles,slug,' . $id,
            'content' => 'required|string',
            'category' => 'required|integer',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $imageName = $article->image; // Keep existing image if no new one is uploaded

        if ($request->hasFile('image')) {
            // Delete old image if it exists
            if ($article->image && file_exists(public_path('medias/images/' . $article->image))) {
                unlink(public_path('medias/images/' . $article->image));
            }

            // Upload new image
            $image = $request->file('image');
            $imageName = uniqid() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('medias/images'), $imageName);
        }

        $article->update([
            'title' => $request->title,
            'slug' => $request->slug,
            'content' => $request->content,
            'category_id' => $request->category,
            'image' => $imageName,
        ]);

        return redirect()->route('article.index')->with('success', 'Article Updated Successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $article = Article::findOrFail($id);

        // Delete associated image file if it exists
        if ($article->image && file_exists(public_path('medias/images/' . $article->image))) {
            unlink(public_path('medias/images/' . $article->image));
        }

        $article->delete();

        return redirect()->route('article.index')->with('success', 'Article Deleted Successfully.');
    }
}
