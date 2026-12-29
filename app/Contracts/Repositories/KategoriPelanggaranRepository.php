<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\KategoriPelanggaranInterface;
use App\Models\KategoriPelanggaran;
use Illuminate\Http\Request;

class KategoriPelanggaranRepository extends BaseRepository implements KategoriPelanggaranInterface
{
    public function __construct(KategoriPelanggaran $model)
    {
        $this->model = $model;
    }

    public function get(): mixed
    {
        return $this->model->query()->latest()->get();
    }

    public function getAktif(): mixed
    {
        return $this->model->query()->where('status_master', 'Aktif')->latest()->get();
    }

    public function search(Request $request): mixed
    {
        return $this->model->query()
            ->when($request->search, fn($q) => $q->where('nama_pelanggaran', 'LIKE', '%' . $request->search . '%'))
            ->when($request->kategori, fn($q) => $q->where('kategori', $request->kategori))
            ->when($request->status_master, fn($q) => $q->where('status_master', $request->status_master))
            ->latest()
            ->paginate(10);
    }

    public function store(array $data): mixed
    {
        return $this->model->query()->create($data);
    }

    public function show(mixed $id): mixed
    {
        return $this->model->query()->findOrFail($id);
    }

    public function update(mixed $id, array $data): mixed
    {
        return $this->show($id)->update($data);
    }

    public function delete(mixed $id): mixed
    {
        return $this->show($id)->delete();
    }
}
