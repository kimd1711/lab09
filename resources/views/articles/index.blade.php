@extends('layouts.app')

@section('title', 'Danh sách bài viết')

@section('content')
  <h1 class="mb-4">Danh sách bài viết</h1>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="mb-3 text-end">
    <a href="{{ route('articles.create') }}" class="btn btn-success">+ Tạo bài viết mới</a>
  </div>

 <div class="row">
  @forelse($articles as $article)
    <div class="col-md-6 mb-3">
      <div class="card shadow-sm border-0">
        @if($article->image_path)
          <img src="{{ asset('storage/' . $article->image_path) }}" class="card-img-top" style="object-fit:cover;height:200px;">
        @endif
        <div class="card-body">
          <h5 class="card-title">{{ $article->title }}</h5>
          <p class="card-text text-muted">{{ Str::limit($article->body, 100) }}</p>

          <div class="d-flex justify-content-between">
            <a href="{{ route('articles.show', $article) }}" class="btn btn-outline-primary btn-sm">👁️ Xem</a>

            @can('update', $article)
                <a href="{{ route('articles.edit', $article) }}" class="btn btn-outline-warning btn-sm">✏️ Sửa</a>
            @endcan

            @can('delete', $article)
                <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Xóa bài này?')">
                    @csrf
                    @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">🗑️ Xóa</button>
                </form>
                @endcan
            </div>
      </div>
    </div>
  @empty
    <p class="text-muted">Chưa có bài viết nào.</p>
  @endforelse
</div>

@endsection
