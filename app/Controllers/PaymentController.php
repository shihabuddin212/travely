<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

class PaymentController extends BaseController
{
    public function callback(Request $request, Response $response, array $args): Response
    {
        $gateway = $args['gateway'];
        
        // Handle payment callback
        // TODO: Implement gateway-specific verification
        
        return $this->redirect($response, '/payment/success');
    }

    public function success(Request $request, Response $response): Response
    {
        return $this->render($response, 'payment/success', [
            'page_title' => 'Payment Successful'
        ]);
    }

    public function fail(Request $request, Response $response): Response
    {
        return $this->render($response, 'payment/fail', [
            'page_title' => 'Payment Failed'
        ]);
    }

    public function cancel(Request $request, Response $response): Response
    {
        return $this->render($response, 'payment/cancel', [
            'page_title' => 'Payment Cancelled'
        ]);
    }
}
