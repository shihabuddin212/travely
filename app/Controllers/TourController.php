<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\TourPackage;

class TourController extends BaseController
{
    private TourPackage $tourPackage;

    public function __construct()
    {
        $this->tourPackage = new TourPackage();
    }

    public function index(Request $request, Response $response): Response
    {
        $params = $request->getQueryParams();
        $packages = $this->tourPackage->search($params);

        return $this->render($response, 'tours/index', [
            'page_title' => 'Tour Packages',
            'packages' => $packages
        ]);
    }

    public function detail(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'];
        $package = $this->tourPackage->getBySlug($slug);

        if (!$package) {
            return $this->redirect($response, '/tours');
        }

        return $this->render($response, 'tours/detail', [
            'page_title' => $package['title'],
            'package' => $package
        ]);
    }
}
