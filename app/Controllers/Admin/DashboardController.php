<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class DashboardController extends BaseController
{
    public function index(Request $request, Response $response): Response
    {
        // Get stats from database
        $stats = [
            'total_bookings' => 0,
            'pending_bookings' => 0,
            'total_revenue' => 0,
            'active_users' => 0
        ];

        return $this->render($response, 'admin/dashboard', [
            'page_title' => 'Admin Dashboard',
            'stats' => $stats
        ]);
    }
}
