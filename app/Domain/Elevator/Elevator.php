<?php

declare(strict_types=1);

namespace App\Domain\Elevator;

use App\Domain\Elevator\Exceptions\InvalidCapacityException;
use App\Domain\Elevator\Exceptions\InvalidFloorException;
use SplQueue;

final class Elevator implements ElevatorInterface
{
    private SplQueue $queue;
    private int $currentFloor = 0;

    public function __construct(private readonly int $capacity)
    {
        if ($capacity <= 0) {
            throw InvalidCapacityException::forCapacity($capacity);
        }

        $this->queue = new SplQueue();
    }

    public function call(int $floor): void
    {
        if ($floor < 0) {
            throw InvalidFloorException::forFloor($floor);
        }

        $this->queue->enqueue($floor);
    }

    public function move(): ?int
    {
        if ($this->queue->isEmpty()) {
            return null;
        }

        $this->currentFloor = (int) $this->queue->dequeue();
        return $this->currentFloor;
    }

    public function getCurrentFloor(): int
    {
        return $this->currentFloor;
    }

    public function getPendingCalls(): SplQueue
    {
        return clone $this->queue;
    }
}