<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\User;

class AuthController extends BaseController
{
    private User $user;

    public function __construct()
    {
        $this->user = new User();
    }

    public function showLogin(Request $request, Response $response): Response
    {
        return $this->render($response, 'auth/login', [
            'page_title' => 'Login'
        ]);
    }

    public function login(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        $email = $data['email'] ?? '';
        $password = $data['password'] ?? '';

        $user = $this->user->authenticate($email, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            
            return $this->redirect($response, '/');
        }

        return $this->render($response, 'auth/login', [
            'page_title' => 'Login',
            'error' => 'Invalid email or password'
        ]);
    }

    public function showRegister(Request $request, Response $response): Response
    {
        return $this->render($response, 'auth/register', [
            'page_title' => 'Register'
        ]);
    }

    public function register(Request $request, Response $response): Response
    {
        $data = $request->getParsedBody();
        
        $userId = $this->user->create([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password_hash' => password_hash($data['password'], PASSWORD_BCRYPT),
            'role' => 'customer',
            'status' => 'active'
        ]);

        if ($userId) {
            $_SESSION['user_id'] = $userId;
            $_SESSION['user_name'] = $data['name'];
            $_SESSION['user_role'] = 'customer';
            
            return $this->redirect($response, '/');
        }

        return $this->render($response, 'auth/register', [
            'page_title' => 'Register',
            'error' => 'Registration failed. Please try again.'
        ]);
    }

    public function logout(Request $request, Response $response): Response
    {
        session_destroy();
        return $this->redirect($response, '/');
    }
}
