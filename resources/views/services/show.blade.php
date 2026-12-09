@extends('layouts.app', ['title' => $service->title, 'description' => $service->summary])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Services', 'heading' => $service->title, 'lead' => $service->summary])
<div class="container-page mt-16 grid gap-12 lg:grid-cols-[1.4fr_1fr]">
    <div class="prose-gc">
        <p class="text-lg">{{ $service->body }}</p>
        @if ($service->inclusions)
            <h2 class="mt-10 text-2xl">What's included</h2>
            <ul class="mt-4 space-y-2">@foreach ($service->inclusions as $i)<li class="flex gap-3"><span class="text-walnut" aria-hidden="true">✓</span>{{ $i }}</li>@endforeach</ul>
        @endif
        @if ($service->exclusions)
            <h2 class="mt-10 text-2xl">Not included</h2>
            <ul class="mt-4 space-y-2">@foreach ($service->exclusions as $e)<li class="flex gap-3"><span class="text-charcoal/50" aria-hidden="true">–</span>{{ $e }}</li>@endforeach</ul>
        @endif
    </div>
    <aside class="h-fit rounded-sm bg-forest p-8 text-linen">
        <h2 class="text-2xl !text-linen">Pricing</h2>
        <p class="mt-3 text-linen/85">@if ($p = $service->publicStartingPrice()) Projects like this typically start around {{ $p }}. This is a non-binding range; @endif Your price comes from measurements and a written scope, and nothing is final until you accept a written proposal.</p>
        <a href="{{ route('start-project', ['service' => $service->slug]) }}" class="btn-light mt-6 w-full">Start this project</a>
    </aside>
</div>
@include('partials.cta')
@endsection
