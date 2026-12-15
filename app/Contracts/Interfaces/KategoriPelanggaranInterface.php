<?php

namespace App\Contracts\Interfaces;

use App\Contracts\Interfaces\Eloquent\DeleteInterface;
use App\Contracts\Interfaces\Eloquent\GetInterface;
use App\Contracts\Interfaces\Eloquent\ShowInterface;
use App\Contracts\Interfaces\Eloquent\StoreInterface;
use App\Contracts\Interfaces\Eloquent\UpdateInterface;
use Illuminate\Http\Request;

interface KategoriPelanggaranInterface extends GetInterface, StoreInterface, UpdateInterface, DeleteInterface, ShowInterface
{
    public function search(Request $request): mixed;
    public function getAktif(): mixed;
}
