<?php

namespace App\Services;

use App\Mail\LeadAcknowledgement;
use App\Mail\NewLeadForOwner;
use App\Models\AuditEvent;
use App\Models\Contact;
use App\Models\Customer;
use App\Models\Lead;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Throwable;

class LeadIntake
{
    public function __construct(private ImageSanitizer $sanitizer) {}

    /**
     * Validate-then-persist pipeline for a web inquiry (spec §8 "New lead").
     *
     * @param  array<string, mixed>  $data  validated input
     * @param  UploadedFile[]  $photos
     * @param  array<int, string|null>  $photoNotes  aligned with $photos by index
     * @param  array<int, bool|string|null>  $photoMarked  aligned with $photos by index
     * @return array{lead: Lead, duplicate: bool}
     */
    public function handle(array $data, array $photos, ?string $ip, array $photoNotes = [], array $photoMarked = []): array
    {
        $dedupe = hash('sha256', implode('|', [
            $data['email'],
            $data['service_id'] ?? '-',
            Str::of($data['description'])->lower()->squish()->limit(500, ''),
        ]));

        // Same person, same project, within 24h: return the existing reference instead of a duplicate.
        $existing = Lead::where('dedupe_hash', $dedupe)->where('created_at', '>=', now()->subDay())->first();
        if ($existing) {
            AuditEvent::record('lead.duplicate_submission', $existing);

            return ['lead' => $existing, 'duplicate' => true];
        }

        $ipHash = $ip ? hash_hmac('sha256', $ip, (string) config('app.key')) : null;
        $correlation = (string) Str::uuid();
        $storedPaths = [];

        try {
            $lead = DB::transaction(function () use ($data, $photos, $photoNotes, $photoMarked, $dedupe, $ipHash, $correlation, &$storedPaths) {
                $contact = Contact::where('email', $data['email'])->first();
                if (! $contact) {
                    $customer = Customer::create(['display_name' => $data['name'], 'source' => 'web']);
                    $contact = $customer->contacts()->create([
                        'name' => $data['name'], 'email' => $data['email'],
                        'phone_e164' => $this->e164($data['phone'] ?? null),
                        'preferred_channel' => $data['preferred_channel'],
                    ]);
                } else {
                    $contact->update(array_filter([
                        'phone_e164' => $this->e164($data['phone'] ?? null),
                        'preferred_channel' => $data['preferred_channel'],
                    ]));
                }

                $this->recordConsents($contact, $data, $ipHash);

                $lead = Lead::create([
                    'reference_no' => $this->referenceNumber(),
                    'customer_id' => $contact->customer_id,
                    'contact_id' => $contact->id,
                    'service_id' => $data['service_id'] ?? null,
                    'zip' => $data['zip'],
                    'outside_service_area' => \App\Models\ServiceArea::isOutside($data['zip']),
                    'city' => $data['city'] ?? null,
                    'description' => $data['description'],
                    'answers' => $data['answers'] ?? null,
                    'measurements' => $data['measurements'] ?? null,
                    'liked_asset_ids' => $data['liked_asset_ids'] ?? null,
                    'dimensions' => $data['dimensions'] ?? null,
                    'desired_finish' => $data['desired_finish'] ?? null,
                    'existing_conditions' => $data['existing_conditions'] ?? null,
                    'budget_band' => $data['budget_band'] ?? null,
                    'timing' => $data['timing'] ?? null,
                    'status' => 'new',
                    'dedupe_hash' => $dedupe,
                    'ip_hash' => $ipHash,
                ]);
                $lead->events()->create(['from_status' => null, 'to_status' => 'new', 'reason' => 'Web inquiry']);

                foreach (array_values($photos) as $i => $photo) {
                    $clean = $this->sanitizer->sanitize($photo);
                    $path = 'leads/'.$lead->id.'/'.Str::random(32).'.'.$clean['ext'];
                    Storage::disk('local')->put($path, $clean['binary']);
                    $storedPaths[] = $path;
                    $lead->attachments()->create([
                        'disk' => 'local', 'path' => $path,
                        'original_name' => Str::limit($photo->getClientOriginalName(), 190, ''),
                        'note' => filled($photoNotes[$i] ?? null) ? Str::limit(trim((string) $photoNotes[$i]), 500, '') : null,
                        'marked_up' => filter_var($photoMarked[$i] ?? false, FILTER_VALIDATE_BOOLEAN),
                        'mime' => $clean['mime'], 'bytes' => strlen($clean['binary']),
                        'sha256' => hash('sha256', $clean['binary']), 'metadata_stripped' => true,
                    ]);
                }

                $lead->update(['score' => app(LeadScorer::class)->score($lead)['score']]);

                AuditEvent::record('lead.created', $lead, [
                    'source' => 'web', 'photos' => count($photos), 'service_id' => $lead->service_id, 'zip' => $lead->zip,
                ], null, $correlation);

                return $lead;
            });
        } catch (Throwable $e) {
            foreach ($storedPaths as $p) {
                Storage::disk('local')->delete($p);
            }
            throw $e;
        }

        // Side effects are queued after commit; a mail failure never loses the lead.
        try {
            Mail::to($lead->contact->email)->queue(new LeadAcknowledgement($lead));
            if ($owner = config('gilbey.owner_notify_email')) {
                Mail::to($owner)->queue(new NewLeadForOwner($lead));
            }
        } catch (Throwable $e) {
            Log::error('Lead notification queueing failed', ['lead' => $lead->reference_no, 'error' => $e->getMessage()]);
        }

        return ['lead' => $lead, 'duplicate' => false];
    }

    private function recordConsents(Contact $contact, array $data, ?string $ipHash): void
    {
        $version = config('gilbey.privacy_wording_version');
        $now = now();
        $channel = match ($data['preferred_channel']) { 'text' => 'sms', 'phone' => 'phone', default => 'email' };

        $contact->consents()->create([
            'channel' => 'email', 'scope' => 'transactional', 'granted' => true,
            'source' => 'web_inquiry_form', 'wording_version' => $version, 'ip_hash' => $ipHash, 'captured_at' => $now,
        ]);
        if ($channel !== 'email') {
            $contact->consents()->create([
                'channel' => $channel, 'scope' => 'transactional', 'granted' => true,
                'source' => 'web_inquiry_form', 'wording_version' => $version, 'ip_hash' => $ipHash, 'captured_at' => $now,
            ]);
        }
        $contact->consents()->create([
            'channel' => 'email', 'scope' => 'marketing', 'granted' => (bool) ($data['marketing_consent'] ?? false),
            'source' => 'web_inquiry_form', 'wording_version' => $version, 'ip_hash' => $ipHash, 'captured_at' => $now,
        ]);
    }

    private function e164(?string $phone): ?string
    {
        if (! $phone) {
            return null;
        }
        $digits = preg_replace('/\D/', '', $phone);

        return strlen($digits) === 10 ? '+1'.$digits : (strlen($digits) === 11 && $digits[0] === '1' ? '+'.$digits : null);
    }

    private function referenceNumber(): string
    {
        do {
            // Random part avoids look-alike characters (0/O, 1/I/L) so references read clearly over the phone.
            $suffix = strtr(strtoupper(Str::random(4)), ['0' => '7', 'O' => 'P', 'I' => 'J', '1' => '8', 'L' => 'M']);
            $ref = 'GC-'.now()->format('ym').'-'.$suffix;
        } while (Lead::withTrashed()->where('reference_no', $ref)->exists());

        return $ref;
    }
}
