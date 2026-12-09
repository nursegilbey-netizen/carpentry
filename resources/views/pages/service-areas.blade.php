@extends('layouts.app', ['title' => 'Service Areas', 'description' => 'Gilbey Carpentry serves McDonough, Ola, Stockbridge, Eagles Landing and Locust Grove, and selectively Fayetteville, Peachtree City, Senoia and Tyrone.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Service areas', 'heading' => 'Where I work', 'lead' => 'Based in McDonough. Travel time affects scheduling and price, so projects closer to home come first.'])
<div class="container-page mt-16 grid gap-10 md:grid-cols-3">
    @foreach (['primary' => ['First priority', 'Most projects in these communities are a good fit.'], 'selective' => ['Selectively', 'Considered for larger or well-suited projects.'], 'approval' => ['By approval', '']] as $tier => [$h, $p])
        @php($list = $areas->where('tier', $tier))
        @if ($list->isNotEmpty())
            <div>
                <h2 class="text-2xl">{{ $h }}</h2>
                <p class="mt-2 text-[15px] text-charcoal/75">{{ $p }}</p>
                <ul class="mt-4 space-y-1.5">@foreach ($list as $a)<li>{{ $a->name }}</li>@endforeach</ul>
            </div>
        @endif
    @endforeach
    <div>
        <h2 class="text-2xl">Elsewhere in metro Atlanta</h2>
        <p class="mt-2 text-[15px] text-charcoal/75">Larger projects are considered case by case. Include your ZIP code in the project planner and you'll get a straight answer.</p>
    </div>
</div>
@include('partials.cta')
@endsection
