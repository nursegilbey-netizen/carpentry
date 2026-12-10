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
            'hero' => self::heroPhoto(),
            'areas' => ServiceArea::where('published', true)->orderBy('sort')->get(),
        ]);
    }

    /** The photo the owner picked for the home banner (if it is still public), else the original kitchen shot. */
    public static function heroPhoto(): ?PortfolioAsset
    {
        $public = fn ($q) => $q->public();
        $picked = config('gilbey.home_hero_asset_id');

        return ($picked ? PortfolioAsset::whereKey($picked)->whereHas('project', $public)->first() : null)
            ?? PortfolioAsset::where('base_path', 'images/portfolio/kitchen-hero')->whereHas('project', $public)->first();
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
