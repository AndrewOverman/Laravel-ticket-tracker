<?php

namespace Tests\Unit\Enums;

use App\Enums\Priority;
use PHPUnit\Framework\TestCase;

class PriorityTest extends TestCase
{
    public function test_priorities_are_stored_as_the_expected_strings(): void
    {
        $this->assertSame('low', Priority::Low->value);
        $this->assertSame('medium', Priority::Medium->value);
        $this->assertSame('high', Priority::High->value);
        $this->assertSame('urgent', Priority::Urgent->value);
    }
}
