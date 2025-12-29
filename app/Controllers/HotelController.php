<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\Hotel;

class HotelController extends BaseController
{
    private Hotel $hotel;

    public function __construct()
    {
        $this->hotel = new Hotel();
    }

    public function index(Request $request, Response $response): Response
    {
        $params = $request->getQueryParams();
        $hotels = $this->hotel->search($params);

        return $this->render($response, 'hotels/index', [
            'page_title' => 'Hotels',
            'hotels' => $hotels
        ]);
    }

    public function detail(Request $request, Response $response, array $args): Response
    {
        $hotelId = $args['id'];
        $hotel = $this->hotel->getById($hotelId);

        if (!$hotel) {
            return $this->redirect($response, '/hotels');
        }

        return $this->render($response, 'hotels/detail', [
            'page_title' => $hotel['name'],
            'hotel' => $hotel
        ]);
    }
}
