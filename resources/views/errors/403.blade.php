@extends('layouts.app')

@section('title', '403 - Không có quyền truy cập')

@section('content')
<div class="text-center py-5">
    <h1 class="display-5 text-danger">🚫 403 - Bạn không có quyền truy cập!</h1>
    <p class="text-muted">Bạn không thể chỉnh sửa hoặc xóa bài viết này.</p>
    <a href="{{ route('articles.index') }}" class="btn btn-primary mt-3">Quay lại</a>
</div>
@endsection
