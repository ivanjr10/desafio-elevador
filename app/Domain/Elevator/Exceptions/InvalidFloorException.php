<?php

declare(strict_types=1);

namespace App\Domain\Elevator\Exceptions;

use DomainException;

final class InvalidFloorException extends DomainException
{
    public static function forFloor(int $floor): self
    {
        return new self("Invalid floor: {$floor}. Must be >= 0.");
    }
}