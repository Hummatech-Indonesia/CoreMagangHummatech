<?php

namespace App\Exports;

use App\Models\PelanggaranSiswa;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PelanggaranSiswaExport implements FromCollection, WithHeadings, WithTitle, ShouldAutoSize, WithStyles
{
    use Exportable;

    public function __construct(
        private ?string $dateFrom    = null,
        private ?string $dateTo      = null,
        private ?string $kategori    = null,
        private ?string $status      = null,
        private ?int    $studentId   = null,
    ) {}

    public function headings(): array
    {
        return ['No', 'Kode', 'Nama Siswa', 'Jenis Pelanggaran', 'Kategori', 'Bobot Poin', 'Tanggal', 'Dilaporkan Oleh', 'Status', 'Detail Durasi', 'Catatan Kepala Magang'];
    }

    public function collection()
    {
        $rows = PelanggaranSiswa::with(['student', 'kategoriPelanggaran'])
            ->when($this->studentId, fn($q) => $q->where('student_id', $this->studentId))
            ->when($this->kategori, fn($q) => $q->where('kategori', $this->kategori))
            ->when($this->status, fn($q) => $q->where('status', $this->status))
            ->when($this->dateFrom, fn($q) => $q->whereDate('tanggal_pelanggaran', '>=', $this->dateFrom))
            ->when($this->dateTo, fn($q) => $q->whereDate('tanggal_pelanggaran', '<=', $this->dateTo))
            ->orderBy('tanggal_pelanggaran')
            ->get();

        return $rows->map(fn($row, $i) => [
            $i + 1,
            $row->kode,
            $row->student->name ?? '-',
            $row->kategoriPelanggaran->nama_pelanggaran ?? '-',
            $row->kategori,
            $row->kategoriPelanggaran->bobot_poin ?? 0,
            Carbon::parse($row->tanggal_pelanggaran)->isoFormat('D MMMM Y'),
            $row->dilaporkan_oleh,
            $row->status,
            $row->detail_durasi ?? '-',
            $row->catatan_kepala_magang ?? '-',
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        $highest = $sheet->getHighestColumn();
        $rows    = $sheet->getHighestRow();

        $sheet->getStyle("A1:{$highest}{$rows}")
            ->getAlignment()->setVertical(Alignment::VERTICAL_CENTER);

        $sheet->getStyle("A1:{$highest}1")
            ->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

        $sheet->getStyle("A1:{$highest}{$rows}")->applyFromArray([
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => '000000']]],
        ]);
    }

    public function title(): string
    {
        return 'Data Pelanggaran';
    }
}
