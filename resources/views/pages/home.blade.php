@extends('layouts.app', ['ogImage' => $hero ? $hero->url(1600) : null])
@section('content')
{{-- Hero --}}
<section class="relative isolate overflow-hidden bg-forest">
    @if ($hero)
        @include('partials.picture', ['asset' => $hero, 'eager' => true, 'class' => 'absolute inset-0 -z-10 h-full w-full object-cover opacity-55'])
    @endif
    <div class="absolute inset-0 -z-10 bg-gradient-to-r from-forest via-forest/80 to-forest/20"></div>
    <div class="container-page py-24 sm:py-32 lg:py-40">
        <p class="eyebrow !text-oak">{{ config('gilbey.descriptor') }} · Henry County, Georgia</p>
        <h1 class="mt-4 max-w-2xl text-4xl leading-tight !text-linen sm:text-6xl">Designed with purpose.<br>Crafted with character.</h1>
        <p class="mt-6 max-w-xl text-lg text-linen/85">Cabinet transformations, built-ins, range hood surrounds and architectural trim, built by one craftsman, one project at a time.</p>
        <div class="mt-9 flex flex-wrap gap-3">
            <a href="{{ route('start-project') }}" class="btn-light">Start a project</a>
            <a href="{{ route('portfolio.index') }}" class="btn border border-linen/60 text-linen hover:bg-linen hover:text-forest">See the work</a>
        </div>
    </div>
</section>

{{-- Services --}}
<section class="container-page mt-24" aria-labelledby="services-h">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">What I build</p>
            <h2 id="services-h" class="mt-2 text-3xl sm:text-4xl">Woodwork that changes how a room feels</h2>
        </div>
        <a href="{{ route('services.index') }}" class="font-semibold text-walnut">All services</a>
    </div>
    <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($services as $s)
            <a href="{{ route('services.show', $s) }}" class="group flex flex-col rounded-sm border border-forest/15 bg-white/60 p-6 no-underline transition hover:border-walnut hover:bg-white">
                <h3 class="text-xl group-hover:text-walnut">{{ $s->title }}</h3>
                <p class="mt-3 flex-1 text-[15px] text-charcoal/80">{{ $s->summary }}</p>
                <span class="mt-5 text-sm font-semibold text-walnut">Learn more <span aria-hidden="true">→</span></span>
            </a>
        @endforeach
    </div>
</section>

{{-- Case study --}}
@if ($caseStudy)
<section class="mt-24 bg-oak-200/50 py-20" aria-labelledby="case-h">
    <div class="container-page grid items-center gap-12 lg:grid-cols-[1.4fr_1fr]">
        <div>
            @if ($pair) @include('partials.before-after', ['pair' => $pair]) @endif
        </div>
        <div>
            <p class="eyebrow">Case study</p>
            <h2 id="case-h" class="mt-2 text-3xl sm:text-4xl">Same cabinets. A different kitchen.</h2>
            <div class="rule my-6"></div>
            <p class="text-charcoal/85">{{ $caseStudy->summary }}</p>
            <ul class="mt-6 space-y-2 text-[15px]">
                <li>— Original boxes retained and extended toward the ceiling</li>
                <li>— New cabinets built to match the existing run</li>
                <li>— Shop-built beadboard and reeded-glass doors</li>
                <li>— Custom range hood with a cedar trim band</li>
                <li>— White oak butcher block, cut, routed and oiled</li>
            </ul>
            <a href="{{ route('portfolio.show', $caseStudy) }}" class="btn-outline mt-8">Read the full project</a>
        </div>
    </div>
</section>
@endif

{{-- Process --}}
<section class="container-page mt-24" aria-labelledby="process-h">
    <p class="eyebrow">How it works</p>
    <h2 id="process-h" class="mt-2 text-3xl sm:text-4xl">A clear process from first photo to final punch list</h2>
    <ol class="mt-10 grid gap-8 md:grid-cols-4">
        @foreach ([['Tell me about the room', 'Send photos and a short description through the project planner.'], ['Consultation', 'If it looks like a fit, we meet at the house to measure and talk through options.'], ['Written proposal', 'You receive a drawing and an itemized proposal. Nothing is binding until you accept it.'], ['Build and install', 'Parts are built in the shop, finished, and installed with care for your home.']] as $i => [$h, $p])
            <li class="border-t-2 border-oak pt-5">
                <span class="font-serif text-3xl text-walnut">0{{ $i + 1 }}</span>
                <h3 class="mt-2 text-xl">{{ $h }}</h3>
                <p class="mt-2 text-[15px] text-charcoal/80">{{ $p }}</p>
            </li>
        @endforeach
    </ol>
</section>

{{-- Portfolio strip --}}
<section class="container-page mt-24" aria-labelledby="work-h">
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <p class="eyebrow">Recent work</p>
            <h2 id="work-h" class="mt-2 text-3xl sm:text-4xl">From the shop</h2>
        </div>
        <a href="{{ route('portfolio.index') }}" class="font-semibold text-walnut">Full portfolio</a>
    </div>
    <div class="mt-10 grid gap-6 sm:grid-cols-3">
        @foreach ($featured as $p)
            @php($cover = $p->cover())
            <a href="{{ route('portfolio.show', $p) }}" class="group no-underline">
                <div class="aspect-[4/3] overflow-hidden rounded-sm bg-charcoal/10">
                    @if ($cover) @include('partials.picture', ['asset' => $cover, 'sizes' => '(min-width: 640px) 33vw, 100vw', 'class' => 'h-full w-full object-cover transition duration-500 group-hover:scale-[1.03]']) @endif
                </div>
                <h3 class="mt-3 text-lg group-hover:text-walnut">{{ $p->title }}</h3>
                <p class="text-sm text-charcoal/70">{{ $p->category }} · {{ $p->year }}</p>
            </a>
        @endforeach
    </div>
</section>

{{-- Service area --}}
<section class="container-page mt-24 grid gap-8 md:grid-cols-2" aria-labelledby="area-h">
    <div>
        <p class="eyebrow">Where I work</p>
        <h2 id="area-h" class="mt-2 text-3xl sm:text-4xl">Based in McDonough, serving Henry County and nearby</h2>
    </div>
    <div class="text-[15px]">
        <p><strong class="text-forest">First priority:</strong> {{ $areas->where('tier', 'primary')->pluck('name')->join(', ', ' and ') }}.</p>
        <p class="mt-3"><strong class="text-forest">Selectively:</strong> {{ $areas->where('tier', 'selective')->pluck('name')->join(', ', ' and ') }}.</p>
        <p class="mt-3 text-charcoal/75">Larger projects elsewhere in metro Atlanta are considered case by case.</p>
        <a href="{{ route('service-areas') }}" class="mt-4 inline-block font-semibold text-walnut">Service areas</a>
    </div>
</section>

@include('partials.cta')
@endsection
