<?php

namespace App\Exceptions;

use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Throwable;
use Illuminate\Support\Facades\Log;

class Handler extends ExceptionHandler
{

    protected $dontReport = [];

    protected $dontFlash = [
        'password',
        'password_confirmation',
    ];

    public function report(Throwable $exception): void
    {
        parent::report($exception);
    }

    public function render($request, Throwable $exception)
    {
        if ($request->expectsJson() || $request->is('api/*')) {
            return $this->prepareJsonResponse($request, $exception);
        }

        return parent::render($request, $exception);
    }

    protected function prepareJsonResponse($request, Throwable $exception): JsonResponse
    {
        $status = 500;
        $payload = [
            'message' => 'Erro interno do servidor.',
        ];

        if ($exception instanceof ValidationException) {
            Log::error('ValidationException: ' . $exception->getMessage(), ['errors' => $exception->errors()]);
            $status = 422;
            $errors = $exception->errors();

            $payload['message'] = 'Dados inválidos.';

            foreach ($errors as $fieldErrors) {
                foreach ($fieldErrors as $msg) {
                    $msgLower = mb_strtolower($msg, 'UTF-8');
                    if (mb_stripos($msgLower, 'these credentials do not match our records') !== false) {
                        $payload['message'] = 'Credenciais Inválidas.';
                        break 2;
                    }

                    if (mb_stripos($msgLower, 'the email has already been taken') !== false) {
                        $payload['message'] = 'Email já cadastrado.';
                        break 2;
                    }
                }
            }

            $payload['errors'] = $errors;
            return response()->json($payload, $status);
        }

        if ($exception instanceof AuthenticationException) {
            Log::error('AuthenticationException: ' . $exception->getMessage());
            $status = 401;
            $payload['message'] = $exception->getMessage() ?: 'Não autenticado.';
            return response()->json($payload, $status);
        }

        if ($exception instanceof AuthorizationException) {
            Log::error('AuthorizationException: ' . $exception->getMessage());
            $status = 403;
            $payload['message'] = $exception->getMessage() ?: 'Não autorizado.';
            return response()->json($payload, $status);
        }

        if ($exception instanceof ModelNotFoundException) {
            Log::error('ModelNotFoundException: ' . $exception->getMessage());
            $status = 404;
            $payload['message'] = $exception->getMessage() ?: 'Recurso não encontrado.';
            return response()->json($payload, $status);
        }

        if ($exception instanceof NotFoundHttpException) {
            Log::error('NotFoundHttpException: ' . $exception->getMessage());
            $status = 404;
            $payload['message'] = 'Endpoint não encontrado.';
            return response()->json($payload, $status);
        }

        if ($exception instanceof MethodNotAllowedHttpException) {
            Log::error('MethodNotAllowedHttpException: ' . $exception->getMessage());
            $status = 405;
            $payload['message'] = 'Método HTTP não permitido para este endpoint.';
            return response()->json($payload, $status);
        }

        if ($exception instanceof ThrottleRequestsException) {
            Log::error('ThrottleRequestsException: ' . $exception->getMessage());
            $status = 429;
            $payload['message'] = 'Muitas requisições. Tente novamente mais tarde.';
            if (method_exists($exception, 'getHeaders')) {
                $headers = $exception->getHeaders();
                return response()->json($payload, $status, $headers);
            }
            return response()->json($payload, $status);
        }

        if ($exception instanceof QueryException) {
            Log::error('QueryException: ' . $exception->getMessage(), [
                'sql' => method_exists($exception, 'getSql') ? $exception->getSql() : null,
                'bindings' => $exception->getBindings() ?? null,
            ]);
            $status = 500;
            $payload['message'] = 'Erro ao acessar o banco de dados.';
            return response()->json($payload, $status);
        }

        Log::error($exception->getMessage(), ['exception' => $exception]);

        return response()->json($payload, $status);
    }
}
