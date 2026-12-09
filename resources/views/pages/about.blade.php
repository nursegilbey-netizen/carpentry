@extends('layouts.app', ['title' => 'About', 'description' => 'Gilbey Carpentry is a small specialty carpentry shop in McDonough, Georgia, focused on cabinetry and architectural woodwork.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'About', 'heading' => 'A small shop, on purpose'])
{{-- OWNER REVIEW: confirm every sentence on this page before launch. --}}
<div class="container-page mt-16 grid gap-12 lg:grid-cols-[1fr_1fr]">
    <div class="prose-gc text-lg">
        <p>Gilbey Carpentry is {{ config('gilbey.owner_first_name') }}'s shop in McDonough, Georgia. Woodworking has been part of his life for more than fifteen years, from furniture for his own family to commercial millwork built in a production shop.</p>
        <p>The business is deliberately small. One substantial project is taken at a time, and the person who measures your room is the person who builds and installs the work.</p>
        <p>The focus is cabinetry and the details that finish a house: transforming cabinets that are worth keeping, building what a room is missing, and fitting trim and stairs with care. Plumbing, electrical and structural work are left to licensed trades.</p>
        @if (config('gilbey.insurance_statement'))<p>{{ config('gilbey.insurance_statement') }}</p>@endif
    </div>
    <div class="space-y-6">
        @if ($kitchen = \App\Models\PortfolioAsset::where('base_path', 'images/portfolio/hood-detail')->first())
            @include('partials.picture', ['asset' => $kitchen, 'sizes' => '(min-width: 1024px) 50vw, 100vw', 'class' => 'w-full rounded-sm'])
        @endif
        <p class="text-sm text-charcoal/70">Range hood with a cedar trim band, from the owner's own kitchen.</p>
    </div>
</div>
@include('partials.cta')
@endsection
