<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\View;

class HomeController extends Controller
{
    public function index()
    {
        // default: try to render index from legacy
        View::render('index');
    }

    public function legacy($path = 'index')
    {
        // Render any legacy file under views/legacy by path (slashes -> dots)
        $path = trim($path, '/');
        $path = str_replace('..', '', $path); // simple safety
        $path = rtrim($path, '.php');
        $path = str_replace('/', DIRECTORY_SEPARATOR, $path);
        require __DIR__ . '/../views/legacy/' . $path . '.php';
    }
}
