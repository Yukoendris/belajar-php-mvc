<?php

namespace Yuko\Belajar\Php\Mvc\Controller;

use Yuko\Belajar\Php\Mvc\App\View;

class HomeController
{
    function index(): void
    {
        $model = [
            "title" => "Belajar PHP Mvc",
            "content" => "Selamat Belajar PHP Mvc dari Programer Zaman Now"    
        ];
        
        View::render('/Home/index', $model);

    }

    function hello(): void
    {
        echo "HomeController.hello()";
    }

    function world(): void
    {
        echo "HomeController.world()";
    }

    function login()
    {
        $request = [
            "username" => $_POST['username'],
            "password" => $_POST['password']
        ];

        $user = [

        ];

        $response = [
            "message" => "Login Sukses" 
        ];
    }

}