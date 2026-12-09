@extends('layouts.app', ['title' => 'Contact', 'description' => 'Contact Gilbey Carpentry in McDonough, Georgia.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Contact', 'heading' => 'Get in touch', 'lead' => config('gilbey.response_note')])
<div class="container-page mt-14 grid gap-10 md:grid-cols-2">
    <div>
        <h2 class="text-2xl">Planning a project?</h2>
        <p class="mt-3 text-charcoal/80">The project planner is the fastest way to a useful answer. It asks for the details needed to tell whether a project is a fit, and lets you attach photos.</p>
        <a href="{{ route('start-project') }}" class="btn-primary mt-6">Open the project planner</a>
    </div>
    <div class="rounded-sm border border-forest/15 bg-white/60 p-8">
        <h2 class="text-2xl">Other questions</h2>
        <ul class="mt-4 space-y-2">
            @if (config('gilbey.email'))<li>Email: <a href="mailto:{{ config('gilbey.email') }}" class="text-walnut">{{ config('gilbey.email') }}</a></li>@endif
            @if (config('gilbey.phone'))<li>Phone: <a href="tel:{{ preg_replace('/\D/', '', config('gilbey.phone')) }}" class="text-walnut">{{ config('gilbey.phone') }}</a></li>@endif
            <li>{{ config('gilbey.hours_note') }}</li>
            <li>{{ config('gilbey.locality') }}, {{ config('gilbey.region') }} (no walk-in location)</li>
        </ul>
    </div>
</div>
@endsection
