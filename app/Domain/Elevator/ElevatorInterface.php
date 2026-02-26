<?php

declare(strict_types=1);

namespace App\Domain\Elevator;

use SplQueue;

interface ElevatorInterface
{
    public function call(int $floor): void;

    public function move(): ?int;

    public function getCurrentFloor(): int;

    public function getPendingCalls(): SplQueue;
}