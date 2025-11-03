<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Throwable;

class Handler extends ExceptionHandler
{
    /**
     * A list of the exception types that are not reported.
     *
     * @var array<int, class-string<Throwable>>
     */
    protected $dontReport = [
        //
    ];

    /**
     * A list of the inputs that are never flashed for validation exceptions.
     *
     * @var array<int, string>
     */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
    ];

    /**
     * Register the exception handling callbacks for the application.
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });
    }

    /**
     * Render an exception into an HTTP response.
     */
    public function render($request, Throwable $exception)
    {
        // ✅ Xử lý riêng lỗi giới hạn request (Throttle)
        if ($exception instanceof ThrottleRequestsException) {
            // Nếu request là AJAX hoặc API → trả JSON
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => '⚠️ Bạn thao tác quá nhanh, vui lòng thử lại sau 1 phút.'
                ], 429);
            }

            // Nếu request là web bình thường → trả HTML
            return response()->view('errors.too-many-requests', [
                'message' => '⚠️ Bạn gửi yêu cầu quá nhanh, vui lòng thử lại sau 1 phút.'
            ], 429);
        }

        return parent::render($request, $exception);
    }
}
