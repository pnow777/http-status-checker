<?php 

declare(strict_types=1);

namespace App\Controller;

use App\HttpStatusChecker;
use App\Request;
use App\View;

class AppController
{
    private Request $request;
    private View $view;
    private HttpStatusChecker $httpStatusChecker;

    public function __construct(Request $request)
    {
        $this->request = $request;
        $this->view = new View();    
        $this->httpStatusChecker = new HttpStatusChecker();
    }

    public function run(): void
    {
        if ($this->request->isPost()) {
            $url = $this->request->postParam('urls');
            $response = $this->httpStatusChecker->codeStatus($url) ?? null;
            $message = $this->httpStatusChecker->message ?? null;
        } else {
            $response = [];
            $message = null;
        }

        $this->view->render([
            'response' => (array) $response,
            'message' => $message
        ]);
    }
}