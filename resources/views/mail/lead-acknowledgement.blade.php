<x-mail::message>
# Thank you, {{ $lead->contact->name }}

Your project inquiry has been received. Your reference number is **{{ $lead->reference_no }}**.

Every inquiry is read personally. You can expect a reply within two business days, either with a few questions, a request to schedule a consultation, or an honest note if the project isn't a good fit.

Receiving your inquiry is not an acceptance of the project or a quote. Pricing comes only from a written proposal after measurements.

Thank you for considering Gilbey Carpentry.

{{ config('gilbey.name') }}<br>
{{ config('gilbey.descriptor') }}
</x-mail::message>
