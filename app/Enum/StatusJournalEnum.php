<?php

namespace App\Enum;

enum StatusJournalEnum :string
{
    case FILLIN = 'fillin';
    case NOTFILLING = 'notfilling';
    case TERLAMBAT = 'terlambat';

    /** Status yang berarti siswa sudah mengisi jurnal (tepat waktu maupun terlambat). */
    public static function filled(): array
    {
        return [self::FILLIN->value, self::TERLAMBAT->value];
    }

    public function label(): string
    {
        return match ($this) {
            self::FILLIN => 'Mengisi',
            self::TERLAMBAT => 'Terlambat',
            self::NOTFILLING => 'Tidak Mengisi',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::FILLIN => 'success',
            self::TERLAMBAT => 'warning',
            self::NOTFILLING => 'danger',
        };
    }
}
