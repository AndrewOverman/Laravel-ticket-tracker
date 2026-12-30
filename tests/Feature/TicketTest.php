<?php

namespace Tests\Feature;

use App\Enums\Priority;
use App\Enums\Status;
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
}
