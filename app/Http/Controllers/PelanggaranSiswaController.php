<?php

namespace App\Http\Controllers;

use App\Contracts\Interfaces\PelanggaranSiswaInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PelanggaranSiswaController extends Controller
{
    public function __construct(private PelanggaranSiswaInterface $pelanggaran) {}

    public function summary()
    {
        $studentId = auth()->user()->student->id;
        $data = $this->pelanggaran->summaryByStudent($studentId);

        return response()->json(['data' => $data]);
    }

    public function index(Request $request)
    {
        $studentId = auth()->user()->student->id;
        $data = $this->pelanggaran->getByStudent($studentId, $request);

        if ($request->wantsJson()) {
            return response()->json($data);
        }

        $summary = $this->pelanggaran->summaryByStudent($studentId);

        return view('student_offline.pelanggaran.index', compact('data', 'summary'));
    }

    public function show(int $id)
    {
        $studentId = auth()->user()->student->id;
        $item = $this->pelanggaran->show($id);

        if ($item->student_id !== $studentId) {
            return response()->json(['message' => 'Forbidden'], 403);
        }

        $student = $item->student;
        $kategori = $item->kategoriPelanggaran;

        $frekuensiJenis = \App\Models\PelanggaranSiswa::where('student_id', $studentId)
            ->where('kategori_pelanggaran_id', $item->kategori_pelanggaran_id)
            ->count();

        $frekuensiTotal = \App\Models\PelanggaranSiswa::where('student_id', $studentId)->count();

        $tim = $student->studentTeams->first()?->hummataskTeam?->name ?? '-';

        $bukti = null;
        if ($item->bukti_file) {
            $path = $item->bukti_file;
            $bukti = [
                'url'         => Storage::disk('public')->url($path),
                'nama_file'   => basename($path),
                'ukuran'      => Storage::disk('public')->exists($path) ? Storage::disk('public')->size($path) : null,
                'waktu_unggah' => $item->updated_at,
            ];
        }

        return response()->json([
            'data' => [
                'kode'                   => '#' . $item->kode,
                'tanggal'                => $item->tanggal_pelanggaran,
                'divisi'                 => $student->division?->name ?? '-',
                'tim'                    => $tim,
                'status_magang'          => $student->internship_type ?? '-',
                'kategori'               => $item->kategori,
                'bobot_poin'             => $kategori?->bobot_poin ?? 0,
                'jenis_pelanggaran'      => $kategori?->nama_pelanggaran ?? '-',
                'dilaporkan_oleh'        => $item->dilaporkan_oleh,
                'detail_durasi'          => $item->detail_durasi,
                'bukti'                  => $bukti,
                'frekuensi_jenis'        => $frekuensiJenis,
                'frekuensi_total'        => $frekuensiTotal,
                'status_tindak_lanjut'   => $item->status,
                'catatan_kepala_magang'  => $item->catatan_kepala_magang,
            ],
        ]);
    }
}
