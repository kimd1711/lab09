@extends('layouts.app')

@section('title', 'Chỉnh sửa bài viết')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <h3 class="mb-4 text-primary">✏️ Chỉnh sửa bài viết</h3>

        <form action="{{ route('articles.update', $article) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title', $article->title) }}">
                @error('title')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Nội dung</label>
                <textarea name="body" rows="6"
                          class="form-control @error('body') is-invalid @enderror">{{ old('body', $article->body) }}</textarea>
                @error('body')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Ảnh minh hoạ (tùy chọn)</label>
                @if($article->image_path)
                    <div class="mb-2">
                        <img src="{{ asset('storage/' . $article->image_path) }}" alt="Ảnh hiện tại" style="max-height:150px;">
                    </div>
                @endif
                <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                       accept=".jpg,.jpeg,.png">
                @error('image')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('articles.index') }}" class="btn btn-secondary ms-2">Quay lại</a>
        </form>
    </div>
</div>
@endsection
