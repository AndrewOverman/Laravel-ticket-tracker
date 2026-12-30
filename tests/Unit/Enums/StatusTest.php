<?php

namespace Tests\Unit\Enums;

use App\Enums\Status;
use PHPUnit\Framework\TestCase;

class StatusTest extends TestCase
{
    public function test_open_ticket_can_move_to_in_progress(): void
    {
        $this->assertTrue(Status::Open->canTransitionTo(Status::InProgress));
    }

    public function test_in_progress_ticket_can_move_to_resolved(): void
    {
        $this->assertTrue(Status::InProgress->canTransitionTo(Status::Resolved));
    }

    public function test_resolved_ticket_can_move_to_closed(): void
    {
        $this->assertTrue(Status::Resolved->canTransitionTo(Status::Closed));
    }

    public function test_resolved_ticket_can_move_to_open(): void
    {
        $this->assertTrue(Status::Resolved->canTransitionTo(Status::Open));
    }

    public function test_closed_ticket_can_move_to_open(): void
    {
        $this->assertTrue(Status::Closed->canTransitionTo(Status::Open));
    }

    public function test_open_ticket_cannot_move_to_resolved(): void
    {
        $this->assertFalse(Status::Open->canTransitionTo(Status::Resolved));
    }

    public function test_open_ticket_cannot_move_to_closed(): void
    {
        $this->assertFalse(Status::Open->canTransitionTo(Status::Closed));
    }

    public function test_in_progress_ticket_cannot_move_to_open(): void
    {
        $this->assertFalse(Status::InProgress->canTransitionTo(Status::Open));
    }

    public function test_open_ticket_cannot_move_to_open(): void
    {
        $this->assertFalse(Status::Open->canTransitionTo(Status::Open));
    }

    public function test_closed_ticket_cannot_move_to_in_progress(): void
    {
        $this->assertFalse(Status::Closed->canTransitionTo(Status::InProgress));
    }

    public function test_statuses_are_stored_as_the_expected_strings(): void
    {
        $this->assertSame('in_progress', Status::InProgress->value);
        $this->assertSame('open', Status::Open->value);
        $this->assertSame('resolved', Status::Resolved->value);
        $this->assertSame('closed', Status::Closed->value);
    }
}
