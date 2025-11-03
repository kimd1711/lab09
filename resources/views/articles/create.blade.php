@extends('layouts.app')

@section('title', 'Tạo bài viết mới')

@section('content')
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="mb-4 text-primary">🖋️ Tạo bài viết mới</h3>

      <form action="{{ route('articles.store') }}" method="post" enctype="multipart/form-data">
        @csrf

        <div class="mb-3">
          <label class="form-label">Tiêu đề</label>
          <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                 value="{{ old('title') }}">
          @error('title')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Nội dung</label>
          <textarea name="body" rows="6"
                    class="form-control @error('body') is-invalid @enderror">{{ old('body') }}</textarea>
          @error('body')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <div class="mb-3">
          <label class="form-label">Ảnh minh hoạ (tùy chọn)</label>
          <input type="file" name="image" class="form-control @error('image') is-invalid @enderror"
                 accept=".jpg,.jpeg,.png">
          @error('image')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="{{ route('articles.index') }}" class="btn btn-secondary ms-2">Quay lại</a>
      </form>
    </div>
  </div>
@endsection
