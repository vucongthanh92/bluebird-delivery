<?php

namespace App\Exceptions;

use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Symfony\Component\HttpKernel\Exception\HttpException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Throwable;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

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
     *
     * @return void
     */
    public function register()
    {
        $this->reportable(function (Throwable $e) {
            //
        });

        $this->renderable(function (NotFoundHttpException $e, $request) {
            if ($request->wantsJson()) {
                abort(response()->json(responseFormatter(DEFAULT_404), 404));
            }
        });

        $this->renderable(function (HttpException $e, $request) {
            if ($request->wantsJson()) {
                abort(response()->json([
                    'response_code' => $e->getStatusCode(),
                    'message' => $e->getMessage(),
                    'content' => null,
                    'errors' => []
                ], $e->getStatusCode()));
            }
        });
    }

    public function report(Throwable $exception)
    {
        // Skip logging in testing environment
        if (app()->environment('testing')) {
            return;
        }

        if ($exception instanceof QueryException) {
            Log::channel('slack')->error('QueryException: ' . $exception->getMessage(), [
                'sql' => $exception->getSql(),
                'bindings' => $exception->getBindings(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'function' => $caller['function'] ?? 'N/A',
                'class' => $caller['class'] ?? 'N/A',
                'env' => app()->environment(),
            ]);
        } else {
            if (app()->bound('log') && $this->shouldReport($exception)) {
                Log::channel('slack')->error('🚨 Uncaught Exception', [
                    'message' => $exception->getMessage(),
                    'file' => $exception->getFile(),
                    'line' => $exception->getLine(),
                    'trace' => $exception->getTraceAsString(),
                    'function' => $caller['function'] ?? 'N/A',
                    'class' => $caller['class'] ?? 'N/A',
                    'env' => app()->environment(),
                ]);
            }
        }
        parent::report($exception);
    }
}
