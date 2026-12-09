@extends('layouts.app', ['title' => 'Inquiry Received'])
@push('head')<meta name="robots" content="noindex">@endpush
@section('content')
<section class="container-page py-24">
    <div class="mx-auto max-w-2xl text-center">
        <p class="eyebrow">Inquiry received</p>
        <h1 class="mt-3 text-4xl sm:text-5xl">Thank you</h1>
        <p class="mt-6 text-lg">Your reference number is</p>
        <p class="mt-2 font-serif text-4xl tracking-wider text-walnut">{{ $reference }}</p>
        @if ($duplicate)
            <p class="mt-6 text-charcoal/80">This looks like the same inquiry you sent earlier today, so it was kept as one request.</p>
        @endif
        <p class="mt-6 text-charcoal/80">{{ config('gilbey.response_note') }} A confirmation email is on its way. Receiving an inquiry isn't an acceptance or a quote; pricing comes from a written proposal after measurements.</p>
        <a href="{{ route('portfolio.index') }}" class="btn-outline mt-10">Browse the portfolio</a>
    </div>
</section>
@endsection
