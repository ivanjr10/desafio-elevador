<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Domain\Elevator\Elevator;
use Illuminate\Console\Command;

final class ElevatorSimulateCommand extends Command
{
    protected $signature = 'elevator:simulate {capacity=8} {--calls=3,7,1 : Comma-separated list of floors}';
    protected $description = 'Simulates elevator calls using FIFO queue (SplQueue).';

   public function handle(): int
    {
        $capacity = (int) $this->argument('capacity');

        $callsOption = $this->option('calls');

        if ($callsOption === null || $callsOption === '') {
            $this->error('No calls provided.');
            return self::FAILURE;
        }

        $rawCalls = explode(',', $callsOption);

        $elevator = new Elevator($capacity);

        $calls = [];

        foreach ($rawCalls as $value) {
            $value = trim($value);

            if (!ctype_digit($value)) {
                $this->error("Invalid floor value: '{$value}'. Use only non-negative integers.");
                return self::FAILURE;
            }

            $calls[] = (int) $value;
        }

         $this->info("Current floor: {$elevator->getCurrentFloor()}");

        $this->info("Registering calls (FIFO): " . implode(', ', $calls));

        foreach ($calls as $floor) {
            $elevator->call($floor);
        }

        $this->newLine();
        $this->line('Moving:');

        while (($floor = $elevator->move()) !== null) {
            $this->line("→ Arrived at floor {$floor}");
        }

        $this->warn('No pending calls.');
        $this->info("Final current floor: {$elevator->getCurrentFloor()}");

        return self::SUCCESS;
    }
}