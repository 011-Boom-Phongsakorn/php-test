<?php

class Controller
{
    protected function view($view, $data = [])
    {
        extract($data); // Extract data to variables

        $viewFile = "views/{$view}.php";
        if (file_exists($viewFile)) {
            ob_start();
            require_once $viewFile;
            $content = ob_get_clean();
            echo $content;
        } else {
            echo "View not found: " . $viewFile;
        }
    }

    protected function redirect($path)
    {
        header("Location: " . BASE_URL . $path);
        exit();
    }
}