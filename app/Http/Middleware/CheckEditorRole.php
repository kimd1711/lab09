<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckEditorRole
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Giả lập: chỉ cho phép nếu query có ?role=editor
        // Thực tế, bạn có thể kiểm tra Auth::user()->role nếu dùng login
        if ($request->query('role') !== 'editor') {
            return response('🚫 Bạn không có quyền truy cập chức năng này!', 403);
        }

        return $next($request);
    }
}
