<?php

namespace App\Enum;

enum StatusJournalEnum :string
{
    case FILLIN = 'fillin';
    case NOTFILLING = 'notfilling';
    case TERLAMBAT = 'terlambat';
}
