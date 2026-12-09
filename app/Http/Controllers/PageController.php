<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use App\Models\PortfolioAsset;
use App\Models\PortfolioProject;
use App\Models\Service;
use App\Models\ServiceArea;
use Illuminate\Contracts\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        $featured = PortfolioProject::public()->where('featured', true)->with('assets')->take(3)->get();
        $caseStudy = PortfolioProject::public()->where('slug', 'founder-kitchen-transformation')->with('assets')->first();

        return view('pages.home', [
            'services' => Service::published()->where('featured', true)->take(4)->get(),
            'featured' => $featured,
            'caseStudy' => $caseStudy,
            'pair' => $caseStudy?->beforeAfterPairs()[0] ?? null,
            'hero' => PortfolioAsset::where('base_path', 'images/portfolio/kitchen-hero')
                ->whereHas('project', fn ($q) => $q->public())->first(),
            'areas' => ServiceArea::where('published', true)->orderBy('sort')->get(),
        ]);
    }

    public function serviceAreas(): View
    {
        return view('pages.service-areas', ['areas' => ServiceArea::where('published', true)->orderBy('sort')->get()]);
    }

    public function faq(): View
    {
        return view('pages.faq', ['faqs' => Faq::published()->get()]);
    }
}
