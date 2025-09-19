<?php
namespace App\Core;

class View
{
    public static function render($view, $data = [])
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
            return;
        }
        $legacy = __DIR__ . '/../views/legacy/' . $view . '.php';
        if (file_exists($legacy)) {
            require $legacy;
            return;
        }
        http_response_code(404);
        echo '<h1>View not found</h1>';
    }
}
