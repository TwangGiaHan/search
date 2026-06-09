<?php
/**
 * HomeController
 * Handles the landing/home page.
 */
class HomeController
{
    public function index(): void
    {
        $data = [
            'title'       => 'HS Code Agent – AI-powered HS Code Lookup',
            'description' => 'Tra cứu mã HS Code thông minh với AI',
        ];
        $this->render('home/index', $data);
    }

    private function render(string $view, array $data = []): void
    {
        extract($data);
        $content = ROOT_PATH . "/app/views/{$view}.php";
        require ROOT_PATH . '/app/views/layouts/main.php';
    }
}
