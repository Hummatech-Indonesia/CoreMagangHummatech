<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Interfaces\KategoriPelanggaranInterface;
use App\Contracts\Interfaces\PelanggaranSiswaInterface;
use App\Contracts\Interfaces\StudentInterface;
use App\Exports\PelanggaranSiswaExport;
use App\Http\Controllers\Controller;
use App\Imports\PelanggaranSiswaImport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Facades\Excel;

class PelanggaranSiswaController extends Controller
{
    public function __construct(
        private PelanggaranSiswaInterface  $pelanggaran,
        private KategoriPelanggaranInterface $kategori,
        private StudentInterface $student,
    ) {}

    public function index(Request $request)
    {
        $data = $this->pelanggaran->search($request);

        if ($request->wantsJson()) {
            return response()->json($data);
        }

        $data->getCollection()->load(['student.division', 'student.studentTeams.hummataskTeam']);
        $studentIds = $data->getCollection()->pluck('student_id')->unique()->all();
        $studentStats = \App\Models\PelanggaranSiswa::query()
            ->whereIn('student_id', $studentIds)
            ->join('kategori_pelanggarans', 'pelanggaran_siswas.kategori_pelanggaran_id', '=', 'kategori_pelanggarans.id')
            ->get(['pelanggaran_siswas.student_id', 'pelanggaran_siswas.kategori_pelanggaran_id', 'kategori_pelanggarans.bobot_poin'])
            ->groupBy('student_id')
            ->map(fn($rows) => [
                'total'    => $rows->count(),
                'poin'     => $rows->sum('bobot_poin'),
                'by_jenis' => $rows->countBy('kategori_pelanggaran_id')->all(),
            ]);

        $kategoris = $this->kategori->getAktif();
        $students  = $this->student->getStudentAccepted();

        return view('admin.page.pelanggaran-siswa.index', compact('data', 'kategoris', 'students', 'studentStats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'student_id'              => 'required|exists:students,id',
            'kategori_pelanggaran_id' => 'required|exists:kategori_pelanggarans,id',
            'tanggal_pelanggaran'     => 'required|date',
            'dilaporkan_oleh'         => 'required|string|max:255',
            'status'                  => 'required|in:Sudah Selesai,Masih Tanggungan',
            'detail_durasi'           => 'nullable|string',
            'bukti_file'              => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'catatan_kepala_magang'   => 'nullable|string',
        ]);

        $data = $request->only(['student_id', 'kategori_pelanggaran_id', 'tanggal_pelanggaran', 'dilaporkan_oleh', 'status', 'detail_durasi', 'catatan_kepala_magang']);

        $kategoriModel = $this->kategori->show($data['kategori_pelanggaran_id']);
        $data['kategori'] = $kategoriModel->kategori;
        $data['kode']     = $this->pelanggaran->generateKode();

        if ($request->hasFile('bukti_file')) {
            $data['bukti_file'] = $request->file('bukti_file')->store('pelanggaran', 'public');
        }

        $this->pelanggaran->store($data);

        return redirect()->back()->with('success', 'Pelanggaran berhasil dicatat');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'student_id'              => 'sometimes|exists:students,id',
            'kategori_pelanggaran_id' => 'sometimes|exists:kategori_pelanggarans,id',
            'tanggal_pelanggaran'     => 'sometimes|date',
            'dilaporkan_oleh'         => 'sometimes|string|max:255',
            'status'                  => 'sometimes|in:Sudah Selesai,Masih Tanggungan',
            'detail_durasi'           => 'nullable|string',
            'bukti_file'              => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'catatan_kepala_magang'   => 'nullable|string',
        ]);

        $data = $request->only(['student_id', 'kategori_pelanggaran_id', 'tanggal_pelanggaran', 'dilaporkan_oleh', 'status', 'detail_durasi', 'catatan_kepala_magang']);

        if (isset($data['kategori_pelanggaran_id'])) {
            $data['kategori'] = $this->kategori->show($data['kategori_pelanggaran_id'])->kategori;
        }

        if ($request->hasFile('bukti_file')) {
            $existing = $this->pelanggaran->show($id);
            if ($existing->bukti_file) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($existing->bukti_file);
            }
            $data['bukti_file'] = $request->file('bukti_file')->store('pelanggaran', 'public');
        }

        $this->pelanggaran->update($id, $data);

        return redirect()->back()->with('success', 'Pelanggaran berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $item = $this->pelanggaran->show($id);
        if ($item->bukti_file) {
            \Illuminate\Support\Facades\Storage::disk('public')->delete($item->bukti_file);
        }
        $this->pelanggaran->delete($id);

        return redirect()->back()->with('success', 'Pelanggaran berhasil dihapus');
    }

    // --- Import ---

    public function importTemplate()
    {
        $template = new class implements FromArray, WithHeadings {
            public function array(): array { return [['Contoh Siswa', 'Contoh Pelanggaran', '2026-12-15', 'Mentor', 'Masih Tanggungan', '', '']]; }
            public function headings(): array { return ['nama_siswa', 'jenis_pelanggaran', 'tanggal_pelanggaran', 'dilaporkan_oleh', 'status', 'detail_durasi', 'catatan_kepala_magang']; }
        };

        return Excel::download($template, 'template-import-pelanggaran.xlsx');
    }

    public function importUpload(Request $request)
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,csv|max:5120']);

        $import = new PelanggaranSiswaImport();
        Excel::import($import, $request->file('file'));

        $failCount = count($import->errors);
        $total     = $import->success + $failCount;

        return redirect()->back()
            ->with('import_total',   $total)
            ->with('import_success', $import->success)
            ->with('import_fail',    $failCount)
            ->with('import_errors',  $import->errors);
    }

    // --- Export ---

    public function export(Request $request)
    {
        $dateFrom  = $request->input('date_from');
        $dateTo    = $request->input('date_to');
        $kategori  = $request->input('kategori');
        $status    = $request->input('status');

        $filename = 'pelanggaran-siswa';
        if ($dateFrom) $filename .= '-' . $dateFrom;
        if ($dateTo && $dateTo !== $dateFrom) $filename .= '_sd_' . $dateTo;
        $filename .= '.xlsx';

        return Excel::download(new PelanggaranSiswaExport($dateFrom, $dateTo, $kategori, $status), $filename);
    }
}
