<?php
namespace App\Core;

class Controller
{
    protected function view($view, $data = [])
    {
        extract($data, EXTR_SKIP);
        $viewFile = __DIR__ . '/../views/' . $view . '.php';
        if (file_exists($viewFile)) {
            require $viewFile;
        } else {
            // fallback to legacy views
            $legacy = __DIR__ . '/../views/legacy/' . $view . '.php';
            if (file_exists($legacy)) {
                require $legacy;
            } else {
                http_response_code(404);
                echo "<h1>View not found: " . htmlspecialchars($view) . "</h1>";
            }
        }
    }
}
