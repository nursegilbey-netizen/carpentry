@extends('layouts.app', ['title' => 'Frequently Asked Questions', 'description' => 'Answers about pricing, scope, finishing, scheduling and service areas for Gilbey Carpentry.'])
@push('head')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqs->map(fn ($f) => ['@type' => 'Question', 'name' => $f->question, 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f->answer]])->values()], JSON_UNESCAPED_SLASHES | JSON_HEX_TAG) !!}</script>
@endpush
@section('content')
@include('partials.page-head', ['eyebrow' => 'FAQ', 'heading' => 'Frequently asked questions'])
<div class="container-page mt-14">
    <div class="mx-auto max-w-3xl divide-y divide-forest/15 border-y border-forest/15">
        @foreach ($faqs as $f)
            <details class="group py-5">
                <summary class="flex cursor-pointer list-none items-center justify-between gap-4 font-serif text-xl text-forest">{{ $f->question }}<span class="text-walnut transition group-open:rotate-45" aria-hidden="true">+</span></summary>
                <p class="mt-3 text-charcoal/80">{{ $f->answer }}</p>
            </details>
        @endforeach
    </div>
</div>
@include('partials.cta')
@endsection
