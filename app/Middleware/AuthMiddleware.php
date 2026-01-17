<?php

namespace Yuko\Belajar\Php\Mvc\Middleware;

class AuthMiddleware implements Middleware
{
    public function before(): void
    {
        session_start();
        if (!isset($_SESSION['user'])) {
            header('Location: /Login');
            exit();
        }
    }
}