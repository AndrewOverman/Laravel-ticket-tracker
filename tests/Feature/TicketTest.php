<?php

namespace Tests\Feature;

use App\Enums\Priority;
use App\Enums\Status;
use App\Exceptions\InvalidStatusTransition;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_new_ticket_defaults_to_open_status_and_medium_priority(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::create([
            'reporter_id' => $user->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
        ]);

        $ticket->refresh();

        $this->assertSame(Priority::Medium, $ticket->priority);
        $this->assertSame(Status::Open, $ticket->status);
    }

    public function test_status_cannot_be_mass_assigned(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::create([
            'reporter_id' => $user->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
            'status' => Status::Closed->value,
        ]);

        $ticket->refresh();

        $this->assertSame(Status::Open, $ticket->status);
    }

    public function test_allowed_status_transition_is_saved(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::create([
            'reporter_id' => $user->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
        ]);

        $ticket->transitionTo(Status::InProgress);
        $ticket->refresh();
        $this->assertSame(Status::InProgress, $ticket->status);
    }

    public function test_blocked_status_transition_throws(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::create([
            'reporter_id' => $user->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
        ]);

        $this->expectException(InvalidStatusTransition::class);
        $ticket->transitionTo(Status::Closed);
    }

    public function test_ticket_belongs_to_reporter(): void
    {
        $user = User::factory()->create();
        $ticket = Ticket::create([
            'reporter_id' => $user->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
        ]);

        $this->assertTrue($user->is($ticket->reporter), 'Ticket reporter is not the user who created it.');
    }

    public function test_ticket_can_be_assigned(): void
    {
        $reporter = User::factory()->create();
        $assignee = User::factory()->create();
        $ticket = Ticket::create([
            'reporter_id' => $reporter->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
            'assignee_id' => $assignee->id,
        ]);

        $this->assertTrue($assignee->is($ticket->assignee));
    }

    public function test_ticket_is_unassigned(): void
    {
        $reporter = User::factory()->create();
        $ticket = Ticket::create([
            'reporter_id' => $reporter->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
        ]);

        $this->assertNull($ticket->assignee);
    }

    public function test_deleting_assignee_unassigns_ticket(): void
    {
        $reporter = User::factory()->create();
        $assignee = User::factory()->create();

        $ticket = Ticket::create([
            'reporter_id' => $reporter->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
            'assignee_id' => $assignee->id,
        ]);

        $assignee->delete();
        $ticket->refresh();

        $this->assertNull($ticket->assignee);
    }

    public function test_deleting_reporter_keeps_ticket(): void
    {
        $reporter = User::factory()->create();

        $ticket = Ticket::create([
            'reporter_id' => $reporter->id,
            'title' => 'Sample Ticket',
            'description' => 'This is a sample ticket for testing.',
        ]);

        $reporter->delete();
        $ticket->refresh();

        $this->assertNull($ticket->reporter);
    }
}
