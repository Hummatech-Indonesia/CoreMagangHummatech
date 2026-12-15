<?php

namespace App\Http\Controllers\Admin;

use App\Contracts\Interfaces\KategoriPelanggaranInterface;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class KategoriPelanggaranController extends Controller
{
    private KategoriPelanggaranInterface $kategori;

    public function __construct(KategoriPelanggaranInterface $kategori)
    {
        $this->kategori = $kategori;
    }

    public function index(Request $request)
    {
        $data = $this->kategori->search($request);

        if ($request->wantsJson()) {
            return response()->json($data);
        }

        return view('admin.page.kategori-pelanggaran.index', compact('data'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_pelanggaran' => 'required|string|max:255',
            'kategori'         => 'required|in:Ringan,Sedang,Berat',
            'bobot_poin'       => 'required|integer|min:0',
            'status_master'    => 'required|in:Aktif,Nonaktif',
            'sanksi_tindakan'  => 'nullable|string',
        ]);

        $item = $this->kategori->store($request->only(['nama_pelanggaran', 'kategori', 'bobot_poin', 'status_master', 'sanksi_tindakan']));

        return redirect()->back()->with('success', 'Kategori pelanggaran berhasil ditambahkan');
    }

    public function update(Request $request, int $id)
    {
        $request->validate([
            'nama_pelanggaran' => 'required|string|max:255',
            'kategori'         => 'required|in:Ringan,Sedang,Berat',
            'bobot_poin'       => 'required|integer|min:0',
            'status_master'    => 'required|in:Aktif,Nonaktif',
            'sanksi_tindakan'  => 'nullable|string',
        ]);

        $this->kategori->update($id, $request->only(['nama_pelanggaran', 'kategori', 'bobot_poin', 'status_master', 'sanksi_tindakan']));

        return redirect()->back()->with('success', 'Kategori pelanggaran berhasil diperbarui');
    }

    public function destroy(int $id)
    {
        $this->kategori->delete($id);
        return redirect()->back()->with('success', 'Kategori pelanggaran berhasil dihapus');
    }
}
