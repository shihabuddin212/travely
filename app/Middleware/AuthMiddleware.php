<?php

namespace App\Middleware;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as RequestHandler;
use Slim\Psr7\Response as SlimResponse;

class AuthMiddleware
{
    private string $requiredRole;

    public function __construct(string $requiredRole = 'customer')
    {
        $this->requiredRole = $requiredRole;
    }

    public function __invoke(Request $request, RequestHandler $handler): Response
    {
        // Check if user is logged in
        if (!isset($_SESSION['user_id'])) {
            $response = new SlimResponse();
            $response->getBody()->write('Unauthorized');
            return $response
                ->withHeader('Location', '/login')
                ->withStatus(302);
        }

        // Check role if specified
        if ($this->requiredRole !== 'customer') {
            if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== $this->requiredRole) {
                $response = new SlimResponse();
                $response->getBody()->write('Forbidden');
                return $response
                    ->withHeader('Location', '/')
                    ->withStatus(302);
            }
        }

        return $handler->handle($request);
    }
}
