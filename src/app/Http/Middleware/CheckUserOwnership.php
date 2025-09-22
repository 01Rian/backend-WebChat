<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Model;

class CheckUserOwnership
{
    public function handle(Request $request, Closure $next): Response
    {
        $routeUser = $request->route('user');

        if ($routeUser instanceof Model) {
            $routeUserId = (int) $routeUser->getKey();
        } elseif (is_numeric($routeUser)) {
            $routeUserId = (int) $routeUser;
        } elseif (is_array($routeUser) && isset($routeUser['id'])) {
            $routeUserId = (int) $routeUser['id'];
        } else {
            $routeUserId = null;
        }

        if ($routeUserId === null || (int) Auth::id() !== $routeUserId) {
            throw new AuthorizationException('Não autorizado a acessar este recurso.');
        }

        return $next($request);
    }
}
