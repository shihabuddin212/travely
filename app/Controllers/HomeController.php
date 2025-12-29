<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class HomeController extends BaseController
{
    public function index(Request $request, Response $response): Response
    {
        return $this->render($response, 'home/index');
    }

    public function health(Request $request, Response $response): Response
    {
        $response->getBody()->write(json_encode([
            'status' => 'healthy',
            'timestamp' => time(),
            'version' => '1.0.0'
        ]));
        
        return $response
            ->withHeader('Content-Type', 'application/json')
            ->withStatus(200);
    }
}
