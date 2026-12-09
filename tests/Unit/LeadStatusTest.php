<?php

namespace Tests\Unit;

use App\Support\LeadStatus;
use PHPUnit\Framework\TestCase;

class LeadStatusTest extends TestCase
{
    public function test_allowed_and_blocked_transitions(): void
    {
        $this->assertTrue(LeadStatus::canTransition('new', 'qualified'));
        $this->assertTrue(LeadStatus::canTransition('qualified', 'consultation_requested'));
        $this->assertFalse(LeadStatus::canTransition('new', 'converted'), 'Cannot skip to converted');
        $this->assertFalse(LeadStatus::canTransition('declined', 'qualified'), 'Declined is terminal');
        $this->assertFalse(LeadStatus::canTransition('new', 'not_a_state'));
    }
}
