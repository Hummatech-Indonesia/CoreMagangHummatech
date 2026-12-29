<?php

namespace App\Imports;

use App\Models\KategoriPelanggaran;
use App\Models\PelanggaranSiswa;
use App\Models\Student;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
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
            $tanggalRaw     = $row['tanggal_pelanggaran'] ?? null;
            $tanggal        = trim((string) $tanggalRaw);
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

            $date = $this->parseTanggal($tanggalRaw);
            if (!$date) {
                $this->errors[] = "Baris {$rowNum}: Format tanggal '{$tanggal}' tidak valid. Gunakan format tanggal Excel atau contoh '15 Desember 2026'.";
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

    private const BULAN = [
        'januari' => 1, 'jan' => 1, 'februari' => 2, 'feb' => 2, 'maret' => 3, 'mar' => 3,
        'april' => 4, 'apr' => 4, 'mei' => 5, 'juni' => 6, 'jun' => 6, 'juli' => 7, 'jul' => 7,
        'agustus' => 8, 'agu' => 8, 'agt' => 8, 'agus' => 8, 'september' => 9, 'sep' => 9, 'sept' => 9,
        'oktober' => 10, 'okt' => 10, 'november' => 11, 'nov' => 11, 'nopember' => 11,
        'desember' => 12, 'des' => 12,
    ];

    /** Terima serial date Excel, "15 Desember 2026", "15/12/2026", atau "2026-12-15". Null jika tidak valid. */
    private function parseTanggal($value): ?string
    {
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        $value = trim((string) $value);
        if ($value === '') return null;

        if (is_numeric($value)) {
            $serial = (float) $value;
            return ($serial >= 1 && $serial < 2958466)
                ? ExcelDate::excelToDateTimeObject($serial)->format('Y-m-d')
                : null;
        }

        $v = mb_strtolower($value);
        if (preg_match('/^(\d{4})-(\d{1,2})-(\d{1,2})/', $v, $m)) {
            [$d, $mo, $y] = [(int) $m[3], (int) $m[2], (int) $m[1]];
        } elseif (preg_match('/^(\d{1,2})[\s\/\-.,]+(\d{1,2})[\s\/\-.,]+(\d{4})$/', $v, $m)) {
            [$d, $mo, $y] = [(int) $m[1], (int) $m[2], (int) $m[3]];
        } elseif (preg_match('/^(\d{1,2})[\s\/\-.,]+([a-z]+)\.?[\s\/\-.,]+(\d{4})$/', $v, $m) && isset(self::BULAN[$m[2]])) {
            [$d, $mo, $y] = [(int) $m[1], self::BULAN[$m[2]], (int) $m[3]];
        } else {
            return null;
        }

        return checkdate($mo, $d, $y) ? sprintf('%04d-%02d-%02d', $y, $mo, $d) : null;
    }

    private function generateKode(): string
    {
        $prefix = 'PLG-' . now()->format('Ym');
        $last   = PelanggaranSiswa::where('kode', 'LIKE', $prefix . '%')->orderByDesc('kode')->value('kode');
        $seq    = $last ? (int) substr($last, strlen($prefix)) + 1 : 1;

        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
