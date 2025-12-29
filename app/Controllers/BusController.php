<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\BusSchedule;

class BusController extends BaseController
{
    private BusSchedule $busSchedule;

    public function __construct()
    {
        $this->busSchedule = new BusSchedule();
    }

    public function search(Request $request, Response $response): Response
    {
        $params = $request->getQueryParams();
        $from = $params['from'] ?? '';
        $to = $params['to'] ?? '';
        $date = $params['date'] ?? date('Y-m-d');

        $schedules = [];
        
        if ($from && $to) {
            $schedules = $this->busSchedule->search($from, $to, $date);
        }

        return $this->render($response, 'bus/search', [
            'page_title' => 'Search Bus Tickets',
            'schedules' => $schedules,
            'from' => $from,
            'to' => $to,
            'date' => $date
        ]);
    }

    public function detail(Request $request, Response $response, array $args): Response
    {
        $scheduleId = $args['id'];
        $schedule = $this->busSchedule->getById($scheduleId);

        if (!$schedule) {
            return $this->redirect($response, '/bus');
        }

        return $this->render($response, 'bus/detail', [
            'page_title' => 'Bus Details',
            'schedule' => $schedule
        ]);
    }
}
