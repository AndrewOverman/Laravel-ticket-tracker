<?php

namespace App\Enums;

enum Status: string
{
    case Open = 'open';
    case InProgress = 'in_progress';
    case Resolved = 'resolved';
    case Closed = 'closed';

    public function canTransitionTo(Status $newStatus): bool
    {
        return match ($this) {
            self::Open => in_array($newStatus, [self::InProgress], true),
            self::InProgress => in_array($newStatus, [self::Resolved], true),
            self::Resolved => in_array($newStatus, [self::Closed, self::Open], true),
            self::Closed => in_array($newStatus, [self::Open], true),
        };
    }
}
