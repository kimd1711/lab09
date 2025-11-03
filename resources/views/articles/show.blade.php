@extends('layouts.app')

@section('title', $article->title)

@section('content')
<div class="card shadow-sm border-0" style="border-radius: 15px;">
    @if($article->image_path)
        <img src="{{ asset('storage/' . $article->image_path) }}"
             class="card-img-top"
             alt="Ảnh minh hoạ"
             style="object-fit: cover; width: 100%; height: 300px;">
    @endif

    <div class="card-body">
        <h2 class="fw-bold">{{ $article->title }}</h2>
        <p class="text-muted">{{ $article->body }}</p>

        <div class="mt-3">
            <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning">✏️ Sửa</a>
            <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger" onclick="return confirm('Bạn chắc muốn xóa bài viết này?')">🗑️ Xóa</button>
            </form>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary">⬅️ Quay lại</a>
        </div>
    </div>
</div>
@endsection
