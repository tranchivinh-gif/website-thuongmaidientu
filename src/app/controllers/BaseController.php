<?php class BaseController
{
    protected function view($view, $data = [])
    {
        extract($data);

        require_once __DIR__ . "/../views/layouts/header.php";
        require_once __DIR__ . "/../views/layouts/section.php";
        require_once __DIR__ . "/../views/layouts/footer.php";
    }

    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }
}
