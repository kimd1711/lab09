<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreArticleRequest;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ArticleController extends Controller
{
    // Danh sách bài viết
    public function index()
    {
        $articles = Article::latest()->get();
        return view('articles.index', compact('articles'));
    }

    // Trang tạo mới
    public function create()
    {
        return view('articles.create');
    }

    // Lưu bài viết mới
    public function store(StoreArticleRequest $request)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('articles', 'public');
            $data['image_path'] = $path;
        }

        Article::create($data);

        return redirect()->route('articles.index')->with('success', 'Tạo bài viết thành công!');
    }

    // Hiển thị chi tiết
    public function show(Article $article)
    {
        return view('articles.show', compact('article'));
    }

    // Trang chỉnh sửa
    public function edit(Article $article)
    {
        $this->authorize('update', $article);
        return view('articles.edit', compact('article'));
    }

    public function update(StoreArticleRequest $request, Article $article)
    {
        $this->authorize('update', $article);

        $data = $request->validated();
        if ($request->hasFile('image')) {
            if ($article->image_path && Storage::disk('public')->exists($article->image_path)) {
                Storage::disk('public')->delete($article->image_path);
            }
            $data['image_path'] = $request->file('image')->store('articles', 'public');
        }

        $article->update($data);

        return redirect()->route('articles.index')->with('success', 'Cập nhật bài viết thành công!');
    }

    public function destroy(Article $article)
    {
        $this->authorize('delete', $article);

        if ($article->image_path && Storage::disk('public')->exists($article->image_path)) {
        Storage::disk('public')->delete($article->image_path);
        }

        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Đã xóa bài viết!');
    }
}
