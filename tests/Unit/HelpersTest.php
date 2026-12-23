<?php

namespace Tests\Unit;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HelpersTest extends TestCase
{
    use RefreshDatabase;

    public function test_currency_and_status_badge_helpers(): void
    {
        $this->assertEquals('৳1,250', aa_currency(1250));
        $this->assertStringContainsString('Awaiting Verification', aa_status_badge('awaiting_verification'));
        $this->assertStringContainsString('status-awaiting_verification', aa_status_badge('awaiting_verification'));
    }

    public function test_payment_methods_and_districts(): void
    {
        $methods = aa_payment_methods();
        $this->assertArrayHasKey('cod', $methods);
        $this->assertArrayHasKey('bkash', $methods);
        $this->assertTrue($methods['cod']['manual']);
        $this->assertFalse($methods['gateway']['manual']);
        $this->assertContains('Dhaka', aa_districts());
        $this->assertContains('Chattogram', aa_districts());
    }

    public function test_activity_log_helper_does_not_throw(): void
    {
        aa_log('test_event', 'Unit test log');
        $this->assertDatabaseHas('activity_logs', ['action' => 'test_event']);
    }
}
