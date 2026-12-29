<?php

use App\Enum\StatusJournalEnum;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $values = implode("','", array_column(StatusJournalEnum::cases(), 'value'));
        DB::statement("ALTER TABLE journals MODIFY status ENUM('{$values}') NOT NULL");
    }

    public function down(): void
    {
        DB::table('journals')->where('status', StatusJournalEnum::TERLAMBAT->value)
            ->update(['status' => StatusJournalEnum::FILLIN->value]);
        DB::statement("ALTER TABLE journals MODIFY status ENUM('fillin','notfilling') NOT NULL");
    }
};
