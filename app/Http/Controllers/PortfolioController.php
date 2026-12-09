<?php

namespace App\Http\Controllers;

use App\Models\PortfolioProject;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    public function index(Request $request): View
    {
        $categories = PortfolioProject::public()->distinct()->orderBy('category')->pluck('category');
        $category = $categories->contains($request->query('category')) ? $request->query('category') : null;

        return view('portfolio.index', [
            'categories' => $categories,
            'category' => $category,
            'projects' => PortfolioProject::public()->with('assets')
                ->when($category, fn ($q) => $q->where('category', $category))->get(),
        ]);
    }

    public function show(string $slug): View
    {
        $project = PortfolioProject::public()->where('slug', $slug)->with('assets')->firstOrFail();

        return view('portfolio.show', ['project' => $project]);
    }
}
