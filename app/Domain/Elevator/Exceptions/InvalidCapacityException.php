<?php

declare(strict_types=1);

namespace App\Domain\Elevator\Exceptions;

use DomainException;

final class InvalidCapacityException extends DomainException
{
    public static function forCapacity(int $capacity): self
    {
        return new self("Invalid capacity: {$capacity}. Must be > 0.");
    }
}