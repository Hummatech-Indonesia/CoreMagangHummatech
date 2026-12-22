<?php

namespace App\Console\Commands;

use App\Enum\StudentStatusEnum;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AlumniCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'update:alumni';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate update student status to alumni';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // '<' today (not '='), so students missed by a skipped run are still caught.
        Student::where('status', StudentStatusEnum::ACCEPTED->value)
            ->whereDate('finish_date', '<', Carbon::today()->toDateString())
            ->update([
                'acepted' => false,
                'status' => StudentStatusEnum::ALUMNUS->value,
            ]);

        $this->info('Update student to alumnus status successfully');
        return 0;
    }
}
