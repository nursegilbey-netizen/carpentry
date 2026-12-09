@extends('layouts.app', ['title' => 'Privacy Notice'])
@section('content')
@include('partials.page-head', ['heading' => 'Privacy notice', 'lead' => 'Version '.config('gilbey.privacy_wording_version').'.'])
{{-- OWNER/LEGAL REVIEW REQUIRED before launch. This is a plain-language draft, not legal advice. --}}
<div class="container-page prose-gc mt-12 max-w-3xl">
    <h2 class="mt-6 text-2xl">What is collected</h2>
    <p>When you use the project planner, {{ config('gilbey.legal_name') }} collects the details you enter (name, email, phone, ZIP code, project description, dimensions, budget range and timing) and any photos you attach. Basic technical data, such as a one-way hash of your IP address, is kept to prevent abuse.</p>
    <h2 class="mt-6 text-2xl">How it is used</h2>
    <p>Your information is used to reply to your inquiry, prepare a consultation or proposal, and run your project if you go ahead. Marketing messages are sent only if you separately opt in, and you can withdraw that at any time.</p>
    <h2 class="mt-6 text-2xl">Photos</h2>
    <p>Photos you upload are stored privately, are not published, and are used only to understand your project. Location data embedded in photos is removed where possible. Photos of your home will never appear on this website without your written permission.</p>
    <h2 class="mt-6 text-2xl">Service providers</h2>
    <p>The site is hosted by Hostinger, and email is delivered through the business's email provider. Inquiries are not currently processed by automated AI tools. If that changes, this notice will be updated to name the provider before it is used.</p>
    <h2 class="mt-6 text-2xl">Retention and your choices</h2>
    <p>Inquiries that don't become projects are deleted or anonymized after 24 months. Records for completed projects are kept as long as tax and contract obligations require. You can ask for a copy of your information, a correction, or deletion where the law allows.</p>
    <h2 class="mt-6 text-2xl">Contact</h2>
    <p>Questions about privacy can be sent through the <a href="{{ route('contact') }}" class="text-walnut">contact page</a>.</p>
</div>
@endsection
