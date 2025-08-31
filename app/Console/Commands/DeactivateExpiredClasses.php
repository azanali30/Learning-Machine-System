<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\SchoolClass;
use Carbon\Carbon;

class DeactivateExpiredClasses extends Command
{
    protected $signature = 'classes:deactivate-expired';
    protected $description = 'Automatically deactivate classes that have been active for 45 minutes';

    public function handle(): int
    {
        $threshold = Carbon::now()->subMinutes(45);

        $count = SchoolClass::where('is_active', true)
            ->whereNotNull('active_at')
            ->where('active_at', '<=', $threshold)
            ->update([
                'is_active' => false,
                'active_at' => null,
                'updated_at' => now(),
            ]);

        $this->info("Deactivated {$count} classes that exceeded 45 minutes.");
        return Command::SUCCESS;
    }
}


