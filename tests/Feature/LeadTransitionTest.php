<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Lead;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class LeadTransitionTest extends TestCase
{
    use RefreshDatabase;

    private function lead(): Lead
    {
        $c = Customer::create(['display_name' => 'A']);
        $contact = $c->contacts()->create(['name' => 'A', 'email' => 'a@example.com']);

        return Lead::create(['reference_no' => 'GC-2612-TEST', 'customer_id' => $c->id, 'contact_id' => $contact->id,
            'zip' => '30253', 'description' => 'x', 'dedupe_hash' => 'h']);
    }

    public function test_transition_records_history(): void
    {
        $lead = $this->lead();
        $lead->transitionTo('qualified');
        $this->assertSame('qualified', $lead->fresh()->status);
        $this->assertDatabaseHas('lead_events', ['lead_id' => $lead->id, 'from_status' => 'new', 'to_status' => 'qualified']);
    }

    public function test_invalid_transition_is_refused(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->lead()->transitionTo('converted');
    }

    public function test_hold_requires_a_reason(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->lead()->transitionTo('on_hold');
    }
}
