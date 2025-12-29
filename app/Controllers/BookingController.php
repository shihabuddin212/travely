<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class BookingController extends BaseController
{
    public function create(Request $request, Response $response): Response
    {
        // Handle booking creation
        $data = $request->getParsedBody();
        
        // TODO: Implement booking logic
        
        return $this->json($response, [
            'success' => true,
            'booking_id' => 12345
        ]);
    }

    public function checkout(Request $request, Response $response): Response
    {
        // Handle checkout
        return $this->render($response, 'booking/checkout');
    }

    public function myBookings(Request $request, Response $response): Response
    {
        // Show user's bookings
        return $this->render($response, 'booking/my-bookings', [
            'page_title' => 'My Bookings'
        ]);
    }
}
