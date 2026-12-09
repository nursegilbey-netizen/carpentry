@extends('layouts.app', ['title' => 'Website Terms'])
@section('content')
@include('partials.page-head', ['heading' => 'Website terms'])
{{-- OWNER/LEGAL REVIEW REQUIRED before launch. --}}
<div class="container-page prose-gc mt-12 max-w-3xl">
    <p>This website describes the services of {{ config('gilbey.legal_name') }}. Descriptions, photos and any price ranges are for general information only and are not offers or quotes.</p>
    <p>Submitting an inquiry does not create a contract or guarantee that a project will be accepted. Work begins only under a written proposal that both parties have accepted.</p>
    <p>Photos and text on this site belong to {{ config('gilbey.legal_name') }} and may not be reused without permission.</p>
    <p>The site is provided as-is. Links to other websites are provided for convenience and are not endorsements.</p>
</div>
@endsection
