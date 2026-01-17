<?php

namespace Yuko\Belajar\Php\Mvc\Middleware;

interface Middleware
{
    function before(): void;
}