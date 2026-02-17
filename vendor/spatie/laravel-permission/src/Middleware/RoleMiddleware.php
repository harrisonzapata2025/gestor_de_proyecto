<?php

namespace Spatie\Permission\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Exceptions\UnauthorizedException;
use Spatie\Permission\Guard;

class RoleMiddleware
{
    public function handle($request, Closure $next, $role, $guard = null)
    {
        $authGuard = Auth::guard($guard);
        $user = $authGuard->user();

        // Soporte para clientes machine-to-machine con Passport
        if (! $user && $request->bearerToken() && config('permission.use_passport_client_credentials')) {
            $user = Guard::getPassportClient($guard);
        }

        if (! $user) {
            throw UnauthorizedException::notLoggedIn();
        }

        if (! method_exists($user, 'hasAnyRole')) {
            throw UnauthorizedException::missingTraitHasRoles($user);
        }

        $roles = explode('|', self::parseRolesToString($role));

        if (! $user->hasAnyRole($roles)) {
            throw UnauthorizedException::forRoles($roles);
        }

        return $next($request);
    }

    /**
     * Genera la cadena para usar el middleware en rutas.
     *
     * Ejemplo: RoleMiddleware::using(['admin', 'editor'], 'api')
     *
     * @param  array|string|\BackedEnum  $role
     * @param  string|null  $guard
     * @return string
     */
    public static function using(array|string|\BackedEnum $role, string $guard = null): string
    {
        $roleString = self::parseRolesToString($role);
        $args = is_null($guard) ? $roleString : "$roleString,$guard";

        return static::class . ':' . $args;
    }

    /**
     * Convierte roles en string separados por '|'.
     *
     * @param  array|string|\BackedEnum  $role
     * @return string
     */
    protected static function parseRolesToString(array|string|\BackedEnum $role): string
    {
        if ($role instanceof \BackedEnum) {
            return $role->value;
        }

        if (is_array($role)) {
            $role = array_map(fn($r) => $r instanceof \BackedEnum ? $r->value : $r, $role);
            return implode('|', $role);
        }

        return (string) $role;
    }
}