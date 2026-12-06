<?php

namespace Tests\Unit;

use App\Models\StudentCard;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class StudentCardValidityTest extends TestCase
{
    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_card_expires_one_year_after_its_issue_date(): void
    {
        $card = new StudentCard();
        $card->generated_at = Carbon::parse('2026-07-05 13:15:00');

        $this->assertSame('2026-07-05', $card->issued_at->toDateString());
        $this->assertSame('2027-07-05', $card->expires_at->toDateString());
    }

    public function test_legacy_card_uses_creation_date_and_remains_valid_through_its_expiry_date(): void
    {
        $card = new StudentCard();
        $card->setAttribute('created_at', Carbon::parse('2026-02-28 09:00:00'));

        $this->assertSame('2027-02-28', $card->expires_at->toDateString());

        Carbon::setTestNow('2027-02-28 23:59:59');
        $this->assertFalse($card->isExpired());

        Carbon::setTestNow('2027-03-01 00:00:00');
        $this->assertTrue($card->isExpired());
    }

    public function test_leap_day_issue_date_expires_on_the_last_day_of_february(): void
    {
        $card = new StudentCard();
        $card->generated_at = Carbon::parse('2024-02-29 12:00:00');

        $this->assertSame('2025-02-28', $card->expires_at->toDateString());
    }
}
