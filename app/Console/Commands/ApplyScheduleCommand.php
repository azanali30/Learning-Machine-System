<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ClassSchedule;
use App\Models\SchoolClass;
use Carbon\Carbon;

class ApplyScheduleCommand extends Command
{
    protected $signature = 'classes:apply-schedule';
    protected $description = 'Activate/deactivate classes based on today\'s schedule every minute';

    public function handle(): int
    {
        $now = Carbon::now();
        $today = $now->toDateString();
        $currentTime = $now->format('H:i:s');

        // Find schedules that should be active now
        $activeSchedules = ClassSchedule::with(['class'])
            ->whereDate('date', $today)
            ->whereTime('start_time', '<=', $currentTime)
            ->whereTime('end_time', '>=', $currentTime)
            ->get();

        // IDs to keep active
        $activeClassIds = $activeSchedules->pluck('school_class_id')->unique()->values();

        // Deactivate classes not in active schedules (and clear teacher assignment)
        SchoolClass::where('is_active', true)
            ->whereNotIn('id', $activeClassIds)
            ->update(['is_active' => false, 'active_at' => null, 'teacher_id' => null, 'updated_at' => now()]);

        // Activate classes that should be active and assign teacher per schedule
        foreach ($activeSchedules as $schedule) {
            $cls = $schedule->class;
            if ($cls) {
                $cls->is_active = true;
                $cls->active_at = now();
                $cls->teacher_id = $schedule->teacher_id;
                $cls->save();
            }
        }

        if ($activeClassIds->count() === 0) {
            $todaySchedules = ClassSchedule::with(['class','teacher'])
                ->whereDate('date', $today)
                ->orderBy('start_time')
                ->get();
            $this->info('No active schedule at ' . $currentTime . ' today (' . $today . ').');
            foreach ($todaySchedules as $sch) {
                $this->line(($sch->class->name ?? 'Class') . ' - ' . ($sch->teacher->name ?? 'Teacher') . ' [' . $sch->start_time . ' - ' . $sch->end_time . ']');
            }
        } else {
            $this->info('Applied schedule: active classes -> ' . $activeClassIds->implode(','));
        }
        return Command::SUCCESS;
    }
}


