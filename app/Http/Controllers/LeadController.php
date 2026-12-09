<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\PortfolioAsset;
use App\Models\Service;
use App\Services\LeadIntake;
use App\Support\Planner;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function create(Request $request): View
    {
        $services = Service::published()->get(['id', 'slug', 'title', 'summary', 'card_image']);
        // Owner-picked samples (admin > Planner sample photos); automatic selection if none are ticked.
        $public = PortfolioAsset::query()->whereIn('role', ['cover', 'after', 'detail'])->whereHas('project', fn ($q) => $q->public());
        $inspiration = (clone $public)->where('show_in_planner', true)->orderBy('planner_sort')->take(16)->get();
        if ($inspiration->isEmpty()) {
            $inspiration = $public->orderBy('portfolio_project_id')->orderBy('sort')->take(16)->get();
        }

        return view('pages.start-project', [
            'services' => $services,
            'preselect' => $services->firstWhere('slug', $request->query('service'))?->id,
            'inspiration' => $inspiration,
        ]);
    }

    public function store(StoreLeadRequest $request, LeadIntake $intake): RedirectResponse
    {
        $data = $request->safe()->except(['photos', 'website', 'answers', 'measure_unsure', 'm', 'liked_asset_ids', 'photo_notes', 'photo_marked']);
        $slug = Service::find($data['service_id'] ?? null)?->slug;
        $data['answers'] = Planner::clean($slug, (array) $request->input('answers', []));
        $data['measurements'] = $request->measurements();
        $data['liked_asset_ids'] = array_values(array_unique(array_map('intval', (array) $request->input('liked_asset_ids', [])))) ?: null;

        $result = $intake->handle(
            $data,
            $request->file('photos', []),
            $request->ip(),
            (array) $request->input('photo_notes', []),
            (array) $request->input('photo_marked', []),
        );

        return redirect()->route('leads.received')->with([
            'reference' => $result['lead']->reference_no,
            'duplicate' => $result['duplicate'],
        ]);
    }

    public function received(): View|RedirectResponse
    {
        if (! session('reference')) {
            return redirect()->route('start-project');
        }

        return view('pages.received', ['reference' => session('reference'), 'duplicate' => session('duplicate')]);
    }
}
