<?php

namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Eloquent\DeleteInterface;
use App\Contracts\Interfaces\Eloquent\GetInterface;
use App\Contracts\Interfaces\Eloquent\ShowInterface;
use App\Contracts\Interfaces\Eloquent\StoreInterface;
use App\Contracts\Interfaces\Eloquent\UpdateInterface;
use Illuminate\Http\Request;

interface PelanggaranSiswaInterface extends GetInterface, StoreInterface, UpdateInterface, DeleteInterface, ShowInterface
{
    public function search(Request $request): mixed;
    public function getByStudent(int $studentId, Request $request): mixed;
    public function summaryByStudent(int $studentId): array;
    public function generateKode(): string;
}
