<?php
namespace App\Middlewares;

use Flight;

/** Redirige vers /login si l'utilisateur n'est pas connecté. */
class AuthMiddleware
{
    public function before(): bool
    {
        if (empty($_SESSION['user'])) {
            Flight::redirect('/liste');
            return false;
        }
        return true;
    }
}
