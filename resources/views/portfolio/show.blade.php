@php($cover = $project->cover())
@extends('layouts.app', ['title' => $project->title, 'description' => $project->summary, 'ogImage' => $cover?->url(1600)])
@section('content')
@include('partials.page-head', ['eyebrow' => $project->category.' · '.$project->year, 'heading' => $project->title, 'lead' => $project->summary])
<div class="container-page mt-14">
    @foreach ($project->beforeAfterPairs() as $pair)
        <div class="mx-auto max-w-4xl">@include('partials.before-after', ['pair' => $pair])</div>
    @endforeach
    <div class="mx-auto mt-14 max-w-3xl">
        <h2 class="text-2xl">Scope</h2>
        <div class="prose-gc mt-4">
            @foreach (preg_split('/\n\s*\n/', $project->scope_text) as $para)<p>{{ $para }}</p>@endforeach
        </div>
    </div>
    @php($gallery = $project->assets->whereNull('pair_key'))
    @if ($gallery->isNotEmpty())
        <h2 class="mt-16 text-2xl">Photos</h2>
        <div class="mt-6 columns-1 gap-6 sm:columns-2 lg:columns-3">
            @foreach ($gallery as $a)
                <figure class="mb-6 break-inside-avoid">
                    @include('partials.picture', ['asset' => $a, 'sizes' => '(min-width: 1024px) 33vw, (min-width: 640px) 50vw, 100vw', 'class' => 'w-full rounded-sm'])
                    @if ($a->caption)<figcaption class="mt-2 text-sm text-charcoal/70">{{ $a->caption }}</figcaption>@endif
                </figure>
            @endforeach
        </div>
    @endif
    <p class="mt-10"><a href="{{ route('portfolio.index') }}" class="font-semibold text-walnut">← All projects</a></p>
</div>
@include('partials.cta')
@endsection
