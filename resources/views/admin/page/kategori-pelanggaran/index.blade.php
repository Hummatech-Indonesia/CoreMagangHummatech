@extends('admin.layouts.app')

@section('style')
    <style>
        .kp-card {
            background: #ffffff;
            border: 1px solid #e5e9f2;
            border-radius: 12px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
        }

        .kp-header {
            padding: 24px 28px 20px;
        }

        .kp-title {
            color: #1f2937;
            font-size: 24px;
            font-weight: 700;
            line-height: 1.3;
            margin: 0;
        }

        .kp-subtitle {
            color: #6b7280;
            font-size: 13.5px;
            margin: 4px 0 0;
        }

        .btn-kp-add {
            background-color: #3cc68a;
            border: 1px solid #3cc68a;
            color: #ffffff;
            border-radius: 10px;
            height: 44px;
            padding: 0 20px;
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: background-color 0.15s ease;
        }

        .btn-kp-add:hover {
            background-color: #33b079;
            border-color: #33b079;
            color: #ffffff;
        }

        .kp-toolbar {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 14px;
            margin-top: 20px;
        }

        .kp-tab-wrap {
            min-width: 460px;
        }

        .kp-tab-wrap .step-arrow-nav .nav-link {
            white-space: nowrap;
            padding: 10px 22px;
        }

        .kp-header-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .btn-kp-import {
            background: #eef2ff;
            border: 1px solid #c7d2fe;
            color: #4b3bc4;
            border-radius: 10px;
            height: 44px;
            padding: 0 18px;
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-kp-import:hover {
            background: #e0e7ff;
            color: #3730a3;
        }

        .btn-kp-export {
            background: #4b3bc4;
            border: 1px solid #4b3bc4;
            color: #ffffff;
            border-radius: 10px;
            height: 44px;
            padding: 0 18px;
            font-weight: 500;
            font-size: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .btn-kp-export:hover {
            background: #3f31a8;
            color: #ffffff;
        }

        .kp-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 0;
            align-items: center;
        }

        .kp-search-group {
            display: flex;
            align-items: stretch;
            width: 280px;
            max-width: 100%;
        }

        .kp-search-group .form-control {
            height: 44px;
            border: 1px solid #e5e9f2;
            border-right: 0;
            border-radius: 9px 0 0 9px;
            font-size: 13.5px;
            color: #1f2937;
            background-color: #ffffff;
            padding-left: 14px;
        }

        .kp-search-group .form-control:focus {
            border-color: #2d8cf0;
            box-shadow: none;
        }

        .kp-search-btn {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            background: #f8fafc;
            border: 1px solid #2d8cf0;
            color: #2d8cf0;
            border-radius: 9px;
            margin-left: -1px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
        }

        .kp-search-btn:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .kp-select {
            height: 44px;
            width: 180px;
            border: 1px solid #e5e9f2;
            border-radius: 9px;
            font-size: 13.5px;
            color: #4b5563;
            padding: 0 34px 0 14px;
            background-color: #ffffff;
        }

        .kp-select:focus {
            border-color: #2d8cf0;
            box-shadow: none;
        }

        .kp-table-wrap {
            padding: 0 28px;
        }

        .kp-table-box {
            border: 1px solid #e5e9f2;
            border-radius: 10px;
            overflow-x: auto;
        }

        .kp-table {
            width: 100%;
            margin-bottom: 0;
            border-collapse: collapse;
        }

        .kp-table thead th {
            background-color: #f1f4f9;
            color: #1f2937;
            font-size: 13.5px;
            font-weight: 600;
            padding: 16px 18px;
            border-bottom: 1px solid #e5e9f2;
            white-space: nowrap;
        }

        .kp-table tbody tr {
            background-color: #ffffff;
            border-bottom: 1px solid #eef1f6;
        }

        .kp-table tbody tr:nth-child(even) {
            background-color: #fafbfd;
        }

        .kp-table tbody tr:last-child {
            border-bottom: 0;
        }

        .kp-table tbody td {
            padding: 16px 18px;
            vertical-align: middle;
            font-size: 13.5px;
            color: #374151;
        }

        .kp-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 92px;
            height: 30px;
            padding: 0 14px;
            border-radius: 999px;
            font-size: 12.5px;
            font-weight: 500;
            white-space: nowrap;
        }

        .kp-badge-ringan {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
        }

        .kp-badge-sedang {
            background: #fff6db;
            border: 1px solid #fde68a;
            color: #b45309;
        }

        .kp-badge-berat {
            background: #fdecec;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .kp-badge-aktif {
            background: #e6f7ee;
            border: 1px solid #a7f3d0;
            color: #059669;
        }

        .kp-badge-nonaktif {
            background: #f1f5f9;
            border: 1px solid #cbd5e1;
            color: #475569;
        }

        .kp-action-btn {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            transition: opacity 0.15s ease;
        }

        .kp-action-btn:hover {
            opacity: 0.85;
        }

        .kp-btn-edit {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
        }

        .kp-btn-delete {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #dc2626;
        }

        .kp-footer {
            padding: 20px 28px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .kp-footer-info {
            color: #6b7280;
            font-size: 13px;
        }

        .kp-pagination {
            display: flex;
            align-items: center;
            gap: 6px;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .kp-pagination .page-link {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border-radius: 8px;
            border: 1px solid #e5e9f2;
            background: #ffffff;
            color: #4b5563;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }

        .kp-pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }

        .kp-pagination .page-item.disabled .page-link {
            color: #9ca3af;
            background: #f9fafb;
            pointer-events: none;
        }

        /* Modal Tambah / Edit Kategori Pelanggaran (Figma 30477:18151) */
        .kp-modal .modal-dialog {
            max-width: 640px;
        }

        .kp-modal .modal-content {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(15, 23, 42, 0.16);
            max-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
        }

        .kp-modal .modal-content > form {
            display: flex;
            flex-direction: column;
            flex: 1 1 auto;
            min-height: 0;
            overflow: hidden;
        }

        .kp-modal .modal-header,
        .kp-modal .modal-footer {
            flex-shrink: 0;
        }

        .kp-modal .modal-body {
            overflow-y: auto;
            flex: 1 1 auto;
            min-height: 0;
        }

        .kp-modal .modal-header {
            padding: 24px 28px;
            border-bottom: 1px solid #e5e9f2;
            align-items: flex-start;
        }

        .kp-modal-title {
            font-size: 20px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .kp-modal-subtitle {
            font-size: 13px;
            color: #6b7280;
            margin: 4px 0 0;
        }

        .kp-modal-close {
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: 0;
            background: #f3f4f6;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .kp-modal-close:hover {
            background: #e5e7eb;
            color: #1f2937;
        }

        .kp-modal .modal-body {
            padding: 24px 28px;
        }

        .kp-label {
            font-size: 13.5px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 8px;
            display: block;
        }

        .kp-input,
        .kp-textarea {
            border: 1px solid #d1d5db;
            border-radius: 9px;
            font-size: 14px;
            color: #1f2937;
            padding: 10px 14px;
        }

        .kp-input {
            height: 46px;
        }

        .kp-input:focus,
        .kp-textarea:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .kp-radio-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .kp-radio-card {
            height: 46px;
            border: 1px solid #d1d5db;
            border-radius: 9px;
            background: #ffffff;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 500;
            color: #374151;
            cursor: pointer;
            margin: 0;
            transition: all 0.15s ease;
        }

        .kp-dot {
            width: 7px;
            height: 7px;
            border-radius: 999px;
            display: inline-block;
        }

        .kp-dot-ringan { background: #2563eb; }
        .kp-dot-sedang { background: #f59e0b; }
        .kp-dot-berat  { background: #ef4444; }

        input[name="kategori"][value="Ringan"]:checked + .kp-radio-card {
            background: #eff6ff;
            border-color: #2563eb;
            color: #2563eb;
        }

        input[name="kategori"][value="Sedang"]:checked + .kp-radio-card {
            background: #fffbeb;
            border-color: #f59e0b;
            color: #b45309;
        }

        input[name="kategori"][value="Berat"]:checked + .kp-radio-card {
            background: #fef2f2;
            border-color: #ef4444;
            color: #dc2626;
        }

        .kp-poin-wrap {
            position: relative;
        }

        .kp-poin-wrap .kp-input {
            padding-right: 54px;
        }

        .kp-poin-suffix {
            position: absolute;
            right: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 13.5px;
            color: #6b7280;
            pointer-events: none;
        }

        .kp-modal .modal-footer {
            background: #f9fafb;
            border-top: 1px solid #e5e9f2;
            padding: 18px 28px;
            gap: 10px;
        }

        .btn-kp-cancel {
            height: 42px;
            padding: 0 20px;
            border-radius: 9px;
            background: #ffffff;
            border: 1px solid #d1d5db;
            color: #374151;
            font-size: 14px;
            font-weight: 500;
        }

        .btn-kp-cancel:hover {
            background: #f3f4f6;
            color: #1f2937;
        }

        .btn-kp-save {
            height: 42px;
            padding: 0 24px;
            border-radius: 9px;
            background: #2563eb;
            border: 1px solid #2563eb;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
        }

        .btn-kp-save:hover {
            background: #1d4ed8;
            border-color: #1d4ed8;
            color: #ffffff;
        }
        @media (max-width: 768px) {
            .kp-header {
                padding: 18px 16px 16px;
            }

            .kp-toolbar {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-tab-wrap {
                min-width: 0;
                width: 100%;
            }

            .kp-filter-bar {
                flex-direction: column;
                align-items: stretch;
            }

            .kp-search-group,
            .kp-select {
                width: 100%;
                min-width: 0;
            }

            .kp-table-wrap {
                padding: 0 16px;
            }

            .kp-footer {
                padding: 16px;
            }
        }
    </style>
@endsection

@section('content')
    <div class="kp-card">
        <div class="kp-header">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
                <div>
                    <h1 class="kp-title">Master Data Pelanggaran</h1>
                    <p class="kp-subtitle">Kelola daftar jenis pelanggaran, kategori tingkat pelanggaran, bobot poin, dan sanksi default</p>
                </div>
                <div class="kp-header-actions">
                    <button type="button" class="btn-kp-import"
                        onclick="iziToast.info({ title: 'Info', message: 'Import master kategori belum tersedia di backend.', position: 'topRight' })">
                        <i class="ri-upload-2-line"></i>
                        <span>Import</span>
                    </button>
                    <button type="button" class="btn-kp-export"
                        onclick="iziToast.info({ title: 'Info', message: 'Export master kategori belum tersedia di backend.', position: 'topRight' })">
                        <i class="ri-download-2-line"></i>
                        <span>Export</span>
                    </button>
                    <button type="button" class="btn-kp-add" id="btn-open-create">
                        <i class="ri-add-line fs-18"></i>
                        <span>Tambah Kategori</span>
                    </button>
                </div>
            </div>

            <div class="kp-toolbar">
                <div class="kp-tab-wrap">
                    <div class="step-arrow-nav">
                        <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="{{ route('administrator.pelanggaran-siswa.index') }}"
                                    class="nav-link" role="tab" aria-selected="false">
                                    Pelanggaran Siswa
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ route('administrator.kategori-pelanggaran.index') }}"
                                    class="nav-link active" role="tab" aria-selected="true">
                                    Master Data Pelanggaran
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <form action="{{ route('administrator.kategori-pelanggaran.index') }}" method="GET" class="kp-filter-bar" id="kp-filter-form">
                <div class="kp-search-group">
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                        placeholder="Cari jenis pelanggaran / sanksi...">
                    <button type="submit" class="kp-search-btn" aria-label="Cari">
                        <i class="ri-search-line"></i>
                    </button>
                </div>

                <select name="kategori" class="form-select kp-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach (['Ringan', 'Sedang', 'Berat'] as $opt)
                        <option value="{{ $opt }}" {{ request('kategori') === $opt ? 'selected' : '' }}>
                            {{ $opt }}
                        </option>
                    @endforeach
                </select>

                <select name="status_master" class="form-select kp-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['Aktif', 'Nonaktif'] as $st)
                        <option value="{{ $st }}" {{ request('status_master') === $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                    @endforeach
                </select>

                @if (request()->filled('search') || request()->filled('kategori') || request()->filled('status_master'))
                    <a href="{{ route('administrator.kategori-pelanggaran.index') }}" class="btn btn-light border"
                        style="height: 44px; border-radius: 9px; display: inline-flex; align-items: center;">
                        Reset
                    </a>
                @endif
                </form>
            </div>
        </div>

        <div class="kp-table-wrap">
            <div class="kp-table-box">
                <table class="kp-table">
                    <thead>
                        <tr>
                            <th style="width: 64px;" class="text-center">No.</th>
                            <th>Jenis Pelanggaran</th>
                            <th style="width: 140px;" class="text-center">Kategori</th>
                            <th style="width: 130px;" class="text-center">Bobot Poin</th>
                            <th>Sanksi / Tindak Lanjut</th>
                            <th style="width: 140px;" class="text-center">Status</th>
                            <th style="width: 120px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $item)
                            <tr>
                                <td class="text-center text-muted">{{ $data->firstItem() + $loop->index }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $item->nama_pelanggaran }}</div>
                                </td>
                                <td class="text-center">
                                    @php
                                        $kategoriClass = match ($item->kategori) {
                                            'Ringan' => 'kp-badge-ringan',
                                            'Sedang' => 'kp-badge-sedang',
                                            default => 'kp-badge-berat',
                                        };
                                    @endphp
                                    <span class="kp-badge {{ $kategoriClass }}">{{ $item->kategori }}</span>
                                </td>
                                <td class="text-center fw-semibold">{{ $item->bobot_poin }} Poin</td>
                                <td>
                                    <span class="text-muted">{{ $item->sanksi_tindakan ?: '-' }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="kp-badge {{ $item->status_master === 'Aktif' ? 'kp-badge-aktif' : 'kp-badge-nonaktif' }}">
                                        {{ $item->status_master }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <div class="d-inline-flex gap-2">
                                        <button type="button" class="kp-action-btn kp-btn-edit btn-edit"
                                            title="Edit"
                                            data-id="{{ $item->id }}"
                                            data-url="{{ route('administrator.kategori-pelanggaran.update', $item->id) }}"
                                            data-nama="{{ $item->nama_pelanggaran }}"
                                            data-kategori="{{ $item->kategori }}"
                                            data-bobot="{{ $item->bobot_poin }}"
                                            data-status="{{ $item->status_master }}"
                                            data-sanksi="{{ $item->sanksi_tindakan }}">
                                            <i class="ri-edit-box-line"></i>
                                        </button>
                                        <button type="button" class="kp-action-btn kp-btn-delete btn-delete"
                                            title="Hapus"
                                            data-url="{{ route('administrator.kategori-pelanggaran.destroy', $item->id) }}">
                                            <i class="ri-delete-bin-line"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <div class="mb-2 text-muted">
                                        <i class="ri-inbox-line" style="font-size: 40px;"></i>
                                    </div>
                                    <h6 class="fw-semibold text-dark mb-1">Belum ada data kategori pelanggaran</h6>
                                    <p class="text-muted small mb-0">
                                        @if (request()->filled('search') || request()->filled('kategori') || request()->filled('status_master'))
                                            Tidak ditemukan data yang sesuai filter. Coba ubah kata kunci atau reset filter.
                                        @else
                                            Klik tombol "Tambah Kategori" untuk menambahkan master kategori pelanggaran baru.
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="kp-footer">
            <div class="kp-footer-info">
                @if ($data->total() > 0)
                    Menampilkan {{ $data->firstItem() }} sampai {{ $data->lastItem() }} dari {{ $data->total() }} data
                @else
                    Menampilkan 0 data
                @endif
            </div>

            @if ($data->hasPages())
                @php
                    $paginator = $data->withQueryString();
                @endphp
                <ul class="kp-pagination">
                    <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() ?? '#' }}" aria-label="Previous">&lsaquo;</a>
                    </li>
                    @for ($page = 1; $page <= $paginator->lastPage(); $page++)
                        <li class="page-item {{ $page === $paginator->currentPage() ? 'active' : '' }}">
                            <a class="page-link" href="{{ $paginator->url($page) }}">{{ $page }}</a>
                        </li>
                    @endfor
                    <li class="page-item {{ !$paginator->hasMorePages() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $paginator->nextPageUrl() ?? '#' }}" aria-label="Next">&rsaquo;</a>
                    </li>
                </ul>
            @endif
        </div>
    </div>

    {{-- Modal Tambah / Edit Kategori Pelanggaran --}}
    <div class="modal fade kp-modal" id="modal-kategori" tabindex="-1" aria-labelledby="modalKategoriTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="kp-modal-title" id="modalKategoriTitle">Tambah / Edit Kategori Pelanggaran</h5>
                        <p class="kp-modal-subtitle">Lengkapi detail jenis, kategori, bobot poin, dan sanksi pelanggaran.</p>
                    </div>
                    <button type="button" class="kp-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="ri-close-line"></i>
                    </button>
                </div>

                <form id="form-kategori" action="{{ route('administrator.kategori-pelanggaran.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="_method" id="form-method" value="POST" disabled>
                    <input type="hidden" name="_form_mode" id="form-mode" value="{{ old('_form_mode', 'create') }}">
                    <input type="hidden" name="_edit_url" id="form-edit-url" value="{{ old('_edit_url') }}">

                    <div class="modal-body">
                        <div class="mb-3">
                            <label for="nama_pelanggaran" class="kp-label">Nama Pelanggaran <span class="text-danger">*</span></label>
                            <input type="text"
                                class="form-control kp-input @error('nama_pelanggaran') is-invalid @enderror"
                                id="nama_pelanggaran" name="nama_pelanggaran"
                                value="{{ old('nama_pelanggaran') }}"
                                placeholder="Contoh: Terlambat masuk magang > 15 menit" required>
                            @error('nama_pelanggaran')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label class="kp-label">Kategori Pelanggaran <span class="text-danger">*</span></label>
                            <div class="kp-radio-grid">
                                <div>
                                    <input type="radio" class="d-none" name="kategori" id="kat_ringan" value="Ringan"
                                        {{ old('kategori', 'Ringan') === 'Ringan' ? 'checked' : '' }}>
                                    <label for="kat_ringan" class="kp-radio-card">
                                        <span class="kp-dot kp-dot-ringan"></span> Ringan
                                    </label>
                                </div>
                                <div>
                                    <input type="radio" class="d-none" name="kategori" id="kat_sedang" value="Sedang"
                                        {{ old('kategori') === 'Sedang' ? 'checked' : '' }}>
                                    <label for="kat_sedang" class="kp-radio-card">
                                        <span class="kp-dot kp-dot-sedang"></span> Sedang
                                    </label>
                                </div>
                                <div>
                                    <input type="radio" class="d-none" name="kategori" id="kat_berat" value="Berat"
                                        {{ old('kategori') === 'Berat' ? 'checked' : '' }}>
                                    <label for="kat_berat" class="kp-radio-card">
                                        <span class="kp-dot kp-dot-berat"></span> Berat
                                    </label>
                                </div>
                            </div>
                            @error('kategori')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="bobot_poin" class="kp-label">Bobot Poin <span class="text-danger">*</span></label>
                                <div class="kp-poin-wrap">
                                    <input type="number" min="0"
                                        class="form-control kp-input @error('bobot_poin') is-invalid @enderror"
                                        id="bobot_poin" name="bobot_poin"
                                        value="{{ old('bobot_poin', 10) }}" required>
                                    <span class="kp-poin-suffix">Poin</span>
                                </div>
                                @error('bobot_poin')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="status_master" class="kp-label">Status Master</label>
                                <select class="form-select kp-input @error('status_master') is-invalid @enderror"
                                    id="status_master" name="status_master" required>
                                    <option value="Aktif" {{ old('status_master', 'Aktif') === 'Aktif' ? 'selected' : '' }}>Aktif</option>
                                    <option value="Nonaktif" {{ old('status_master') === 'Nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                                </select>
                                @error('status_master')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-0">
                            <label for="sanksi_tindakan" class="kp-label">Sanksi / Tindakan</label>
                            <textarea class="form-control kp-textarea @error('sanksi_tindakan') is-invalid @enderror"
                                id="sanksi_tindakan" name="sanksi_tindakan" rows="3"
                                placeholder="Tuliskan sanksi atau tindakan yang diberikan...">{{ old('sanksi_tindakan') }}</textarea>
                            @error('sanksi_tindakan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn-kp-cancel" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-kp-save">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('admin.components.delete-modal-component')
@endsection

@section('script')
    <script>
        (function () {
            const storeUrl = @json(route('administrator.kategori-pelanggaran.store'));
            const modalEl = document.getElementById('modal-kategori');
            const modal = new bootstrap.Modal(modalEl);
            const form = document.getElementById('form-kategori');
            const titleEl = document.getElementById('modalKategoriTitle');
            const methodInput = document.getElementById('form-method');
            const modeInput = document.getElementById('form-mode');
            const editUrlInput = document.getElementById('form-edit-url');

            function setKategoriRadio(val) {
                document.querySelectorAll('input[name="kategori"]').forEach(function (radio) {
                    radio.checked = (radio.value === val);
                });
            }

            document.getElementById('btn-open-create').addEventListener('click', function () {
                titleEl.textContent = 'Tambah Kategori Pelanggaran';
                form.action = storeUrl;
                methodInput.value = 'POST';
                methodInput.disabled = true;
                modeInput.value = 'create';
                editUrlInput.value = '';

                document.getElementById('nama_pelanggaran').value = '';
                setKategoriRadio('Ringan');
                document.getElementById('bobot_poin').value = 10;
                document.getElementById('status_master').value = 'Aktif';
                document.getElementById('sanksi_tindakan').value = '';

                modal.show();
            });

            document.querySelectorAll('.btn-edit').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    titleEl.textContent = 'Edit Kategori Pelanggaran';
                    form.action = btn.dataset.url;
                    methodInput.value = 'PUT';
                    methodInput.disabled = false;
                    modeInput.value = 'edit';
                    editUrlInput.value = btn.dataset.url;

                    document.getElementById('nama_pelanggaran').value = btn.dataset.nama || '';
                    setKategoriRadio(btn.dataset.kategori || 'Ringan');
                    document.getElementById('bobot_poin').value = btn.dataset.bobot || 0;
                    document.getElementById('status_master').value = btn.dataset.status || 'Aktif';
                    document.getElementById('sanksi_tindakan').value = btn.dataset.sanksi || '';

                    modal.show();
                });
            });

            document.querySelectorAll('.btn-delete').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const deleteForm = document.getElementById('form-delete');
                    deleteForm.action = btn.dataset.url;
                    bootstrap.Modal.getOrCreateInstance(document.getElementById('modal-delete')).show();
                });
            });

            @if ($errors->any())
                (function () {
                    const isEdit = modeInput.value === 'edit' && editUrlInput.value;
                    titleEl.textContent = isEdit ? 'Edit Kategori Pelanggaran' : 'Tambah Kategori Pelanggaran';
                    form.action = isEdit ? editUrlInput.value : storeUrl;
                    methodInput.value = isEdit ? 'PUT' : 'POST';
                    methodInput.disabled = !isEdit;
                    modal.show();
                })();
            @endif
        })();
    </script>
@endsection
