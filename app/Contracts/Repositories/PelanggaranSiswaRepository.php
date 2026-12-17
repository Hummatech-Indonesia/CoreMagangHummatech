<?php

namespace App\Contracts\Repositories;

use App\Contracts\Interfaces\PelanggaranSiswaInterface;
use App\Models\PelanggaranSiswa;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PelanggaranSiswaRepository extends BaseRepository implements PelanggaranSiswaInterface
{
    public function __construct(PelanggaranSiswa $model)
    {
        $this->model = $model;
    }

    public function generateKode(): string
    {
        $prefix = 'PLG-' . now()->format('Ym');
        $last = $this->model->query()
            ->where('kode', 'LIKE', $prefix . '%')
            ->orderByDesc('kode')
            ->value('kode');

        $seq = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }

    public function get(): mixed
    {
        return $this->model->query()->with(['student', 'kategoriPelanggaran'])->latest()->paginate(10);
    }

    public function search(Request $request): mixed
    {
        return $this->model->query()
            ->with(['student', 'kategoriPelanggaran'])
            ->when($request->search, fn($q) => $q->whereHas('student', fn($s) => $s->where('name', 'LIKE', '%' . $request->search . '%')))
            ->when($request->kategori, fn($q) => $q->where('kategori', $request->kategori))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->when($request->date_from, fn($q) => $q->whereDate('tanggal_pelanggaran', '>=', $request->date_from))
            ->when($request->date_to, fn($q) => $q->whereDate('tanggal_pelanggaran', '<=', $request->date_to))
            ->latest()
            ->paginate(10);
    }

    public function getByStudent(int $studentId, Request $request): mixed
    {
        return $this->model->query()
            ->with('kategoriPelanggaran')
            ->where('student_id', $studentId)
            ->when($request->search, fn($q) => $q->whereHas('kategoriPelanggaran', fn($k) => $k->where('nama_pelanggaran', 'LIKE', '%' . $request->search . '%')))
            ->when($request->kategori, fn($q) => $q->where('kategori', $request->kategori))
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate(10);
    }

    public function summaryByStudent(int $studentId): array
    {
        $query = $this->model->query()->where('student_id', $studentId);

        $total = (clone $query)->count();
        $berat = (clone $query)->where('kategori', 'Berat')->count();
        $sedang = (clone $query)->where('kategori', 'Sedang')->count();
        $ringan = (clone $query)->where('kategori', 'Ringan')->count();
        $tanggungan = (clone $query)->where('status', 'Masih Tanggungan')->count();
        $selesai = (clone $query)->where('status', 'Sudah Selesai')->count();
        $totalPoin = (clone $query)->join('kategori_pelanggarans', 'pelanggaran_siswas.kategori_pelanggaran_id', '=', 'kategori_pelanggarans.id')
            ->sum('kategori_pelanggarans.bobot_poin');

        return [
            'total_pelanggaran'  => $total,
            'breakdown'          => ['Berat' => $berat, 'Sedang' => $sedang, 'Ringan' => $ringan],
            'tanggungan_pelanggaran' => $tanggungan,
            'pelanggaran_selesai'    => $selesai,
            'total_poin'             => $totalPoin,
        ];
    }

    public function store(array $data): mixed
    {
        return $this->model->query()->create($data);
    }

    public function show(mixed $id): mixed
    {
        return $this->model->query()
            ->with(['student.division', 'student.studentTeams.hummataskTeam', 'kategoriPelanggaran'])
            ->findOrFail($id);
    }

    public function update(mixed $id, array $data): mixed
    {
        return $this->model->query()->findOrFail($id)->update($data);
    }

    public function delete(mixed $id): mixed
    {
        return $this->model->query()->findOrFail($id)->delete();
    }
}
