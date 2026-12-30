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
        $ticket = Ticket::factory()->create(['status' => Status::Open]);

        $ticket->transitionTo(Status::InProgress);
        $ticket->refresh();

        $this->assertSame(Status::InProgress, $ticket->status);
    }

    public function test_blocked_status_transition_throws(): void
    {
        $ticket = Ticket::factory()->create(['status' => Status::Open]);

        $this->expectException(InvalidStatusTransition::class);
        $ticket->transitionTo(Status::Closed);
    }

    public function test_ticket_belongs_to_reporter(): void
    {
        $reporter = User::factory()->create();
        $ticket = Ticket::factory()->create(['reporter_id' => $reporter->id]);

        $this->assertTrue($reporter->is($ticket->reporter), 'Ticket reporter is not the user who created it.');
    }

    public function test_ticket_can_be_assigned(): void
    {
        $assignee = User::factory()->create();
        $ticket = Ticket::factory()->create(['assignee_id' => $assignee->id]);

        $this->assertTrue($assignee->is($ticket->assignee));
    }

    public function test_ticket_is_unassigned(): void
    {
        $ticket = Ticket::factory()->create(['assignee_id' => null]);

        $this->assertNull($ticket->assignee);
    }

    public function test_deleting_assignee_unassigns_ticket(): void
    {
        $assignee = User::factory()->create();
        $ticket = Ticket::factory()->create(['assignee_id' => $assignee->id]);

        $assignee->delete();
        $ticket->refresh();

        $this->assertNull($ticket->assignee);
    }

    public function test_deleting_reporter_keeps_ticket(): void
    {
        $reporter = User::factory()->create();
        $ticket = Ticket::factory()->create(['reporter_id' => $reporter->id]);

        $reporter->delete();
        $ticket->refresh();

        $this->assertNull($ticket->reporter);
    }

    public function test_factory_creates_a_valid_ticket(): void
    {
        $ticket = Ticket::factory()->create();

        $this->assertModelExists($ticket);
        $this->assertNotNull($ticket->reporter);
    }

    public function test_deleted_ticket_is_kept_but_hidden_from_queries(): void
    {
        $ticket = Ticket::factory()->create();
        $ticket->delete();

        $this->assertSoftDeleted($ticket);
        $this->assertNull(Ticket::find($ticket->id));
    }
}
