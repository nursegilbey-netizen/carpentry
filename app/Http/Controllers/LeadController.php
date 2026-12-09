<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Service;
use App\Services\LeadIntake;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function create(Request $request): View
    {
        $services = Service::published()->get(['id', 'slug', 'title']);

        return view('pages.start-project', [
            'services' => $services,
            'preselect' => $services->firstWhere('slug', $request->query('service'))?->id,
        ]);
    }

    public function store(StoreLeadRequest $request, LeadIntake $intake): RedirectResponse
    {
        $result = $intake->handle(
            $request->safe()->except(['photos', 'website']),
            $request->file('photos', []),
            $request->ip(),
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
