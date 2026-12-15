<?php

namespace App\Imports;

use App\Models\KategoriPelanggaran;
use App\Models\PelanggaranSiswa;
use App\Models\Student;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class PelanggaranSiswaImport implements ToCollection, WithHeadingRow
{
    public array $errors  = [];
    public int   $success = 0;

    public function failCount(): int
    {
        return count($this->errors);
    }

    public function collection(Collection $rows)
    {
        foreach ($rows as $index => $row) {
            $rowNum = $index + 2;

            $studentName    = trim($row['nama_siswa'] ?? '');
            $namaJenis      = trim($row['jenis_pelanggaran'] ?? '');
            $tanggal        = trim($row['tanggal_pelanggaran'] ?? '');
            $dilaporkan     = trim($row['dilaporkan_oleh'] ?? '');
            $status         = trim($row['status'] ?? 'Masih Tanggungan');
            $detailDurasi   = trim($row['detail_durasi'] ?? '');
            $catatan        = trim($row['catatan_kepala_magang'] ?? '');

            if (!$studentName && !$namaJenis) continue;

            $student = Student::where('name', $studentName)->first();
            if (!$student) {
                $this->errors[] = "Baris {$rowNum}: Siswa '{$studentName}' tidak ditemukan.";
                continue;
            }

            $kategori = KategoriPelanggaran::where('nama_pelanggaran', $namaJenis)->where('status_master', 'Aktif')->first();
            if (!$kategori) {
                $this->errors[] = "Baris {$rowNum}: Jenis pelanggaran '{$namaJenis}' tidak ditemukan atau nonaktif.";
                continue;
            }

            try {
                $date = Carbon::parse($tanggal)->format('Y-m-d');
            } catch (\Exception $e) {
                $this->errors[] = "Baris {$rowNum}: Format tanggal '{$tanggal}' tidak valid.";
                continue;
            }

            if (!in_array($status, ['Sudah Selesai', 'Masih Tanggungan'])) {
                $status = 'Masih Tanggungan';
            }

            $kode = $this->generateKode();

            PelanggaranSiswa::create([
                'kode'                   => $kode,
                'student_id'             => $student->id,
                'kategori_pelanggaran_id' => $kategori->id,
                'kategori'               => $kategori->kategori,
                'tanggal_pelanggaran'    => $date,
                'detail_durasi'          => $detailDurasi ?: null,
                'dilaporkan_oleh'        => $dilaporkan,
                'status'                 => $status,
                'catatan_kepala_magang'  => $catatan ?: null,
            ]);

            $this->success++;
        }
    }

    private function generateKode(): string
    {
        $prefix = 'PLG-' . now()->format('Ym');
        $last   = PelanggaranSiswa::where('kode', 'LIKE', $prefix . '%')->orderByDesc('kode')->value('kode');
        $seq    = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
