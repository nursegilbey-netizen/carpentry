<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use App\Models\Service;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $urls = collect(['home', 'services.index', 'portfolio.index', 'process', 'about', 'service-areas', 'faq', 'start-project', 'contact', 'privacy', 'terms'])
            ->map(fn ($r) => route($r))
            ->merge(Service::published()->get()->map(fn ($s) => route('services.show', $s)))
            ->merge(PortfolioProject::public()->get()->map(fn ($p) => route('portfolio.show', $p->slug)));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">';
        foreach ($urls as $u) {
            $xml .= '<url><loc>'.e($u).'</loc></url>';
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }
}
