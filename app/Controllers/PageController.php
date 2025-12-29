<?php

namespace App\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use App\Models\ContentPage;

class PageController extends BaseController
{
    private ContentPage $contentPage;

    public function __construct()
    {
        $this->contentPage = new ContentPage();
    }

    public function about(Request $request, Response $response): Response
    {
        return $this->render($response, 'pages/about', [
            'page_title' => 'About Us - আমাদের সম্পর্কে'
        ]);
    }

    public function contact(Request $request, Response $response): Response
    {
        return $this->render($response, 'pages/contact', [
            'page_title' => 'Contact Us - যোগাযোগ করুন'
        ]);
    }

    public function terms(Request $request, Response $response): Response
    {
        return $this->render($response, 'pages/terms', [
            'page_title' => 'Terms & Conditions'
        ]);
    }

    public function privacy(Request $request, Response $response): Response
    {
        return $this->render($response, 'pages/privacy', [
            'page_title' => 'Privacy Policy'
        ]);
    }

    public function show(Request $request, Response $response, array $args): Response
    {
        $slug = $args['slug'];
        
        // Handle static pages
        if ($slug === 'about') {
            return $this->about($request, $response);
        }
        
        if ($slug === 'contact') {
            return $this->contact($request, $response);
        }

        if ($slug === 'terms') {
            return $this->terms($request, $response);
        }

        if ($slug === 'privacy') {
            return $this->privacy($request, $response);
        }

        $page = $this->contentPage->getBySlug($slug);

        if (!$page || $page['status'] !== 'published') {
            return $this->redirect($response, '/');
        }

        return $this->render($response, 'pages/show', [
            'page_title' => $page['title'],
            'page' => $page
        ]);
    }
}
