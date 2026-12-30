<?php

namespace App\Models;

use App\Enums\Priority;
use App\Enums\Status;
use App\Exceptions\InvalidStatusTransition;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['reporter_id', 'title', 'description'])]
class Ticket extends Model
{
    protected $attributes = [
        'priority' => 'medium',
        'status' => 'open',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'priority' => Priority::class,
            'status' => Status::class,
        ];
    }

    public function transitionTo(Status $newStatus): void
    {
        if (! $this->status->canTransitionTo($newStatus)) {
            throw new InvalidStatusTransition("Cannot transition from {$this->status->value} to {$newStatus->value}");
        }

        $this->status = $newStatus;
        $this->save();
    }
}
