@extends('layouts.app', ['title' => 'Services', 'description' => 'Cabinet transformations, range hood surrounds, built-ins, architectural trim and custom furniture in McDonough and Henry County, GA.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Services', 'heading' => 'Carpentry focused on cabinetry and the details that finish a room', 'lead' => 'Every project starts with a conversation and a measured drawing. Plumbing, electrical and structural work are outside this scope and are left to licensed trades.'])
<div class="container-page mt-16 grid gap-6 md:grid-cols-2">
    @foreach ($services as $s)
        <article class="flex flex-col rounded-sm border border-forest/15 bg-white/60 p-8">
            <h2 class="text-2xl"><a class="no-underline hover:text-walnut" href="{{ route('services.show', $s) }}">{{ $s->title }}</a></h2>
            <p class="mt-3 flex-1 text-charcoal/80">{{ $s->summary }}</p>
            <div class="mt-6 flex items-center justify-between">
                <span class="text-sm text-charcoal/70">@if ($p = $s->publicStartingPrice()) Projects typically from {{ $p }} @else Priced from a measured scope @endif</span>
                <a href="{{ route('services.show', $s) }}" class="font-semibold text-walnut">Details</a>
            </div>
        </article>
    @endforeach
</div>
@include('partials.cta')
@endsection
