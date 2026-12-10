@extends('layouts.app', ['title' => 'Service Areas', 'description' => 'Gilbey Carpentry is based in McDonough, Georgia, and works across Henry County and communities within about 45 minutes, from Fayette County to intown Atlanta.'])
@section('content')
@include('partials.page-head', ['eyebrow' => 'Service areas', 'heading' => 'Where I work', 'lead' => 'Based in McDonough, working across Henry County and communities within about 45 minutes.'])
<div class="container-page mt-16 grid gap-10 md:grid-cols-3">
    <div class="md:col-span-2">
        <h2 class="text-2xl">Communities I serve</h2>
        <ul class="mt-4 grid gap-x-8 gap-y-1.5 sm:grid-cols-2">@foreach ($areas as $a)<li>{{ $a->name }}</li>@endforeach</ul>
    </div>
    <div>
        <h2 class="text-2xl">Not on the list?</h2>
        <p class="mt-2 text-[15px] text-charcoal/75">If you're nearby, ask. Include your ZIP code in the project planner and you'll get a straight answer.</p>
    </div>
</div>
@include('partials.cta')
@endsection
