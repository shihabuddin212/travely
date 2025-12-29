<?php

namespace App\Core;

use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use App\Controllers\HomeController;
use App\Controllers\BusController;
use App\Controllers\TourController;
use App\Controllers\HotelController;
use App\Controllers\AuthController;
use App\Controllers\BookingController;
use App\Controllers\PaymentController;
use App\Controllers\PageController;
use App\Controllers\Admin\DashboardController;
use App\Middleware\AuthMiddleware;

class Router
{
    private App $app;

    public function __construct(App $app)
    {
        $this->app = $app;
    }

    public function register(): void
    {
        // Public Routes
        $this->app->get('/', [HomeController::class, 'index']);
        $this->app->get('/health', [HomeController::class, 'health']);

        // Bus Routes
        $this->app->get('/bus', [BusController::class, 'search']);
        $this->app->get('/bus/{id}', [BusController::class, 'detail']);

        // Tour Routes
        $this->app->get('/tours', [TourController::class, 'index']);
        $this->app->get('/tours/{slug}', [TourController::class, 'detail']);

        // Hotel Routes
        $this->app->get('/hotels', [HotelController::class, 'index']);
        $this->app->get('/hotels/{id}', [HotelController::class, 'detail']);

        // Authentication Routes
        $this->app->get('/login', [AuthController::class, 'showLogin']);
        $this->app->post('/login', [AuthController::class, 'login']);
        $this->app->get('/register', [AuthController::class, 'showRegister']);
        $this->app->post('/register', [AuthController::class, 'register']);
        $this->app->get('/logout', [AuthController::class, 'logout']);

        // Booking Routes (Protected)
        $this->app->group('', function (RouteCollectorProxy $group) {
            $group->post('/booking', [BookingController::class, 'create']);
            $group->post('/checkout', [BookingController::class, 'checkout']);
            $group->get('/my-bookings', [BookingController::class, 'myBookings']);
        })->add(new AuthMiddleware());

        // Payment Routes
        $this->app->post('/payment/callback/{gateway}', [PaymentController::class, 'callback']);
        $this->app->get('/payment/success', [PaymentController::class, 'success']);
        $this->app->get('/payment/fail', [PaymentController::class, 'fail']);
        $this->app->get('/payment/cancel', [PaymentController::class, 'cancel']);

        // Static Pages
        $this->app->get('/page/{slug}', [PageController::class, 'show']);

        // Admin Routes (Protected)
        $this->app->group('/admin', function (RouteCollectorProxy $group) {
            $group->get('', [DashboardController::class, 'index']);
            $group->get('/dashboard', [DashboardController::class, 'index']);
            
            // Add more admin routes here
        })->add(new AuthMiddleware('admin'));
    }
}
