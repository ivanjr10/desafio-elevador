<?php

declare(strict_types=1);

namespace Tests\Unit\Domain\Elevator;

use App\Domain\Elevator\Elevator;
use App\Domain\Elevator\Exceptions\InvalidCapacityException;
use App\Domain\Elevator\Exceptions\InvalidFloorException;
use PHPUnit\Framework\TestCase;

final class ElevatorTest extends TestCase
{
    public function test_starts_at_ground_floor(): void
    {
        $elevator = new Elevator(5);
        $this->assertSame(0, $elevator->getCurrentFloor());
    }

    public function test_processes_calls_in_fifo_order(): void
    {
        $elevator = new Elevator(5);

        $elevator->call(3);
        $elevator->call(7);
        $elevator->call(1);

        $this->assertSame(3, $elevator->move());
        $this->assertSame(7, $elevator->move());
        $this->assertSame(1, $elevator->move());
        $this->assertNull($elevator->move());
    }

    public function test_throws_for_negative_floor(): void
    {
        $this->expectException(InvalidFloorException::class);

        $elevator = new Elevator(5);
        $elevator->call(-1);
    }

    public function test_throws_for_invalid_capacity(): void
    {
        $this->expectException(InvalidCapacityException::class);

        new Elevator(0);
    }

    public function test_pending_calls_returns_a_clone_queue(): void
    {
        $elevator = new Elevator(5);
        $elevator->call(2);

        $pending = $elevator->getPendingCalls();
        $pending->dequeue(); // mexe na cópia

        // original deve continuar intacto
        $this->assertSame(2, $elevator->move());
    }
}