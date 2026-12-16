@extends('student_offline.layouts.app')

@section('style')
    <style>
        .plg-banner {
            background: #ebf3fe;
            border-radius: 14px;
            border: 1px solid #dbe7fb;
            box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .plg-banner-inner {
            padding: 26px 32px;
            min-height: 140px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
        }

        .plg-banner-title {
            font-size: 26px;
            font-weight: 700;
            color: #3f4a5a;
            margin: 0 0 8px;
        }

        .plg-breadcrumb {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13.5px;
            color: #6b7280;
            margin: 0;
            padding: 0;
            list-style: none;
        }

        .plg-breadcrumb a {
            color: #5a6a85;
            text-decoration: none;
        }

        .plg-breadcrumb a:hover {
            color: #2563eb;
        }

        .plg-card {
            background: #ffffff;
            border: 1px solid #e5e9f2;
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
            margin-bottom: 28px;
        }

        .plg-card-header {
            padding: 22px 24px 18px;
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
        }

        .plg-card-title {
            font-size: 18px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .plg-card-subtitle {
            font-size: 13px;
            color: #6b7280;
            margin: 4px 0 0;
        }

        .plg-filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            align-items: center;
        }

        .plg-search-wrap {
            position: relative;
            width: 245px;
        }

        .plg-search-wrap i {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 16px;
            pointer-events: none;
        }

        .plg-search-wrap input {
            height: 42px;
            padding-left: 36px;
            border: 1px solid #e5e9f2;
            border-radius: 9px;
            font-size: 13.5px;
            color: #1f2937;
            background-color: #ffffff;
        }

        .plg-select {
            height: 42px;
            width: 165px;
            border: 1px solid #e5e9f2;
            border-radius: 9px;
            font-size: 13.5px;
            color: #4b5563;
            padding: 0 32px 0 14px;
            background-color: #ffffff;
        }

        .plg-table-wrap {
            padding: 0 24px;
        }

        .plg-table-box {
            border: 1px solid #e5e9f2;
            border-radius: 10px;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        .plg-table {
            width: 100%;
            margin: 0;
            border-collapse: collapse;
        }

        .plg-table thead th {
            background: #f1f4f9;
            color: #1f2937;
            font-size: 13px;
            font-weight: 600;
            padding: 14px 16px;
            border-bottom: 1px solid #e5e9f2;
            white-space: nowrap;
        }

        .plg-table tbody tr {
            background: #ffffff;
            border-bottom: 1px solid #eef1f6;
        }

        .plg-table tbody tr:nth-child(even) {
            background: #fafbfd;
        }

        .plg-table tbody tr:last-child {
            border-bottom: 0;
        }

        .plg-table tbody td {
            padding: 15px 16px;
            vertical-align: middle;
            font-size: 13.5px;
            color: #374151;
        }

        .plg-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            height: 28px;
            padding: 0 12px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 500;
            white-space: nowrap;
        }

        .plg-badge-ringan {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
            min-width: 80px;
        }

        .plg-badge-sedang {
            background: #fff6db;
            border: 1px solid #fde68a;
            color: #b45309;
            min-width: 80px;
        }

        .plg-badge-berat {
            background: #fdecec;
            border: 1px solid #fecaca;
            color: #dc2626;
            min-width: 80px;
        }

        .plg-badge-poin {
            background: #f3f4f6;
            border: 1px solid #e5e7eb;
            color: #374151;
            font-weight: 600;
        }

        .plg-badge-selesai {
            background: #e6f7ee;
            border: 1px solid #a7f3d0;
            color: #059669;
            min-width: 138px;
        }

        .plg-badge-tanggungan {
            background: #fff7ed;
            border: 1px solid #fed7aa;
            color: #c2410c;
            min-width: 138px;
        }

        .btn-plg-detail {
            height: 34px;
            padding: 0 14px;
            border-radius: 8px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #2563eb;
            font-size: 12.5px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .btn-plg-detail:hover {
            background: #dbeafe;
            color: #1d4ed8;
        }

        .plg-footer {
            padding: 18px 24px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .plg-footer-info {
            font-size: 13px;
            color: #6b7280;
        }

        .plg-pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 6px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .plg-pagination .page-link {
            min-width: 34px;
            height: 34px;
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

        .plg-pagination .page-item.active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: #ffffff;
            font-weight: 600;
        }

        .plg-pagination .page-item.disabled .page-link {
            color: #9ca3af;
            background: #f9fafb;
            pointer-events: none;
        }

        /* Modal Detail Pelanggaran Saya (Figma 30503:23551 — 1160px) */
        #modal-detail-pelanggaran {
            --bs-modal-width: 1160px;
        }

        .plg-modal .modal-dialog {
            max-width: min(1160px, 94vw) !important;
            width: 94vw !important;
        }

        .plg-modal .modal-content {
            border: 0;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 20px 44px rgba(15, 23, 42, 0.18);
            max-height: calc(100vh - 2rem);
            display: flex;
            flex-direction: column;
        }

        .plg-modal .modal-header {
            padding: 20px 26px;
            border-bottom: 1px solid #e5e9f2;
            align-items: center;
            flex-shrink: 0;
        }

        .plg-modal-close {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            border: 0;
            background: #f3f4f6;
            color: #6b7280;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
        }

        .plg-modal-close:hover {
            background: #e5e7eb;
            color: #1f2937;
        }

        .plg-modal .modal-footer {
            padding: 16px 26px;
            border-top: 1px solid #e5e9f2;
            background: #f9fafb;
            flex-shrink: 0;
        }

        .plg-modal .modal-body {
            padding: 22px 26px;
            background: #ffffff;
            overflow-y: auto;
            flex: 1 1 auto;
            min-height: 0;
        }

        .plg-detail-section {
            border: 1px solid #e5e9f2;
            border-radius: 12px;
            margin-bottom: 16px;
            overflow: hidden;
        }

        .plg-detail-section:last-child {
            margin-bottom: 0;
        }

        .plg-detail-section-head {
            padding: 12px 18px;
            border-bottom: 1px solid #eef1f6;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            background: #f8fafc;
        }

        .plg-detail-section-title {
            font-size: 13.5px;
            font-weight: 700;
            color: #1f2937;
            margin: 0;
        }

        .plg-detail-section-body {
            padding: 16px 18px;
        }

        .plg-meta-label {
            font-size: 12px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .plg-meta-value {
            font-size: 13.5px;
            font-weight: 600;
            color: #1f2937;
            overflow-wrap: break-word;
        }

        .plg-bukti-card {
            border: 1px solid #e5e9f2;
            border-radius: 10px;
            overflow: hidden;
        }

        .plg-bukti-preview {
            background: #1a2234;
            min-height: 170px;
            max-height: 280px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: #cbd5e1;
            overflow: hidden;
        }

        .plg-bukti-preview img {
            width: 100%;
            max-height: 280px;
            object-fit: contain;
            display: block;
        }

        .plg-bukti-meta {
            padding: 12px 14px;
            background: #ffffff;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 10px;
        }

        .plg-note-box {
            background: #f8fafc;
            border: 1px solid #e5e9f2;
            border-radius: 9px;
            padding: 12px 14px;
            font-size: 13px;
            color: #374151;
            display: flex;
            gap: 10px;
            align-items: flex-start;
        }

        @media (max-width: 768px) {
            .plg-card-header {
                padding: 18px 16px 14px;
                flex-direction: column;
                align-items: stretch;
            }

            .plg-filter-bar {
                flex-direction: column;
                align-items: stretch;
                width: 100%;
            }

            .plg-search-wrap,
            .plg-select {
                width: 100%;
                min-width: 0;
            }

            .plg-table-wrap {
                padding: 0 16px;
            }

            .plg-footer {
                padding: 16px;
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 576px) {
            .plg-banner-title {
                font-size: 20px;
            }

            .plg-table {
                min-width: 720px;
            }

            .plg-modal .modal-header,
            .plg-modal .modal-body,
            .plg-modal .modal-footer {
                padding: 16px;
            }
        }
    </style>
@endsection

@section('content')
    {{-- Banner + Breadcrumb (Figma 30488:22624) --}}
    <div class="plg-banner">
        <div class="plg-banner-inner">
            <div>
                <h4 class="plg-banner-title">Pelanggaran Saya</h4>
                <ol class="plg-breadcrumb">
                    <li><a href="/siswa-offline">Dashboard</a></li>
                    <li>&bull;</li>
                    <li aria-current="page">Pelanggaran Saya</li>
                </ol>
            </div>
            <div class="d-none d-sm-block" style="margin-bottom: -36px; margin-right: 24px;">
                <img src="{{ asset('assets-user/dist/images/breadcrumb/ChatBc.png') }}" alt=""
                    class="img-fluid" style="max-height: 145px;">
            </div>
        </div>
    </div>

    {{-- 4 Kartu Statistik (Figma 30503:23127) --}}
    <div class="row">
        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card mb-4 bg-light-primary shadow-none">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary text-light rounded d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 42px; height: 42px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-shield-exclamation">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 3a12 12 0 0 0 8.5 3a12 12 0 0 1 -8.5 15a12 12 0 0 1 -8.5 -15a12 12 0 0 0 8.5 -3" />
                                <path d="M12 8v4" />
                                <path d="M12 16h.01" />
                            </svg>
                        </div>
                        <h6 class="card-subtitle mb-0">Total Pelanggaran</h6>
                    </div>
                    <div class="row mt-3">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h3 class="mb-0">{{ $summary['total_pelanggaran'] ?? 0 }} Kali</h3>
                            <span class="ms-auto text-muted">Pelanggaran</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card mb-4 bg-light-warning shadow-none">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-warning text-light rounded d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 42px; height: 42px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-clock">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0" />
                                <path d="M12 7v5l3 3" />
                            </svg>
                        </div>
                        <h6 class="card-subtitle mb-0">Tanggungan Pelanggaran</h6>
                    </div>
                    <div class="row mt-3">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h3 class="mb-0">{{ $summary['tanggungan_pelanggaran'] ?? 0 }} Kali</h3>
                            <span class="ms-auto text-muted">Pelanggaran</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card mb-4 bg-light-success shadow-none">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-success text-light rounded d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 42px; height: 42px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-circle-check">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0" />
                                <path d="M9 12l2 2l4 -4" />
                            </svg>
                        </div>
                        <h6 class="card-subtitle mb-0">Pelanggaran Selesai</h6>
                    </div>
                    <div class="row mt-3">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h3 class="mb-0">{{ $summary['pelanggaran_selesai'] ?? 0 }} Kali</h3>
                            <span class="ms-auto text-muted">Pelanggaran</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 col-sm-12">
            <div class="card mb-4 bg-light-danger shadow-none">
                <div class="card-body">
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-danger text-light rounded d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 42px; height: 42px;">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round" class="icon icon-tabler icons-tabler-outline icon-tabler-star">
                                <path stroke="none" d="M0 0h24v24H0z" fill="none" />
                                <path d="M12 17.75l-6.172 3.245l1.179 -6.873l-5 -4.867l6.9 -1l3.086 -6.253l3.086 6.253l6.9 1l-5 4.867l1.179 6.873z" />
                            </svg>
                        </div>
                        <h6 class="card-subtitle mb-0">Total Poin</h6>
                    </div>
                    <div class="row mt-3">
                        <div class="d-flex justify-content-between align-items-baseline">
                            <h3 class="mb-0">{{ $summary['total_poin'] ?? 0 }} Poin</h3>
                            <span class="ms-auto text-muted">Akumulasi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Card Tabel Riwayat Pelanggaran Saya --}}
    <div class="plg-card">
        <div class="plg-card-header">
            <div>
                <h5 class="plg-card-title">Riwayat Pelanggaran Saya</h5>
                <p class="plg-card-subtitle">Klik tombol Detail untuk melihat informasi lengkap, bukti, dan catatan Kepala Magang.</p>
            </div>

            <form action="{{ route('pelanggaran-saya.index') }}" method="GET" class="plg-filter-bar">
                <div class="plg-search-wrap">
                    <i class="ti ti-search"></i>
                    <input type="text" class="form-control" name="search" value="{{ request('search') }}"
                        placeholder="Cari pelanggaran...">
                </div>

                <select name="kategori" class="form-select plg-select" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach (['Ringan', 'Sedang', 'Berat'] as $kat)
                        <option value="{{ $kat }}" {{ request('kategori') === $kat ? 'selected' : '' }}>
                            {{ $kat }}
                        </option>
                    @endforeach
                </select>

                <select name="status" class="form-select plg-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    @foreach (['Masih Tanggungan', 'Sudah Selesai'] as $st)
                        <option value="{{ $st }}" {{ request('status') === $st ? 'selected' : '' }}>
                            {{ $st }}
                        </option>
                    @endforeach
                </select>

                @if (request()->filled('search') || request()->filled('kategori') || request()->filled('status'))
                    <a href="{{ route('pelanggaran-saya.index') }}" class="btn btn-light border"
                        style="height: 40px; border-radius: 9px; display: inline-flex; align-items: center; justify-content: center;">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        <div class="plg-table-wrap">
            <div class="plg-table-box">
                <table class="plg-table">
                    <thead>
                        <tr>
                            <th style="width: 60px;" class="text-center">No.</th>
                            <th>Pelanggaran</th>
                            <th style="width: 165px;" class="text-center">Tanggal Pelanggaran</th>
                            <th style="width: 120px;" class="text-center">Kategori</th>
                            <th style="width: 110px;" class="text-center">Poin</th>
                            <th style="width: 170px;" class="text-center">Status</th>
                            <th style="width: 115px;" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data as $item)
                            @php
                                $kategoriClass = match ($item->kategori) {
                                    'Ringan' => 'plg-badge-ringan',
                                    'Sedang' => 'plg-badge-sedang',
                                    default => 'plg-badge-berat',
                                };
                                $statusClass = $item->status === 'Sudah Selesai' ? 'plg-badge-selesai' : 'plg-badge-tanggungan';
                            @endphp
                            <tr class="plg-data-row">
                                <td class="text-center text-muted" data-label="No.">
                                    <span>{{ $data->firstItem() + $loop->index }}</span>
                                </td>
                                <td data-label="Pelanggaran">
                                    <span class="fw-semibold text-dark">{{ $item->kategoriPelanggaran->nama_pelanggaran ?? '-' }}</span>
                                </td>
                                <td class="text-center text-nowrap" data-label="Tanggal">
                                    <span>{{ \Carbon\Carbon::parse($item->tanggal_pelanggaran)->locale('id')->translatedFormat('d M Y') }}</span>
                                </td>
                                <td class="text-center" data-label="Kategori">
                                    <span class="plg-badge {{ $kategoriClass }}">{{ $item->kategori }}</span>
                                </td>
                                <td class="text-center" data-label="Poin">
                                    <span class="plg-badge plg-badge-poin">{{ $item->kategoriPelanggaran->bobot_poin ?? 0 }} Poin</span>
                                </td>
                                <td class="text-center" data-label="Status">
                                    <span class="plg-badge {{ $statusClass }}">{{ $item->status }}</span>
                                </td>
                                <td class="text-center" data-label="Aksi">
                                    <button type="button" class="btn-plg-detail btn-detail-pelanggaran"
                                        data-url="{{ route('pelanggaran-saya.show', $item->id) }}">
                                        <i class="ti ti-eye"></i>
                                        <span>Detail</span>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            @php
                                $isFiltered = request()->filled('search') || request()->filled('kategori') || request()->filled('status');
                            @endphp
                            <tr>
                                <td colspan="7" class="text-center py-5 px-3">
                                    <div class="mb-2" style="color: {{ $isFiltered ? '#9ca3af' : '#10b981' }};">
                                        <i class="ti {{ $isFiltered ? 'ti-search-off' : 'ti-shield-check' }}" style="font-size: 46px;"></i>
                                    </div>
                                    <h6 class="fw-semibold text-dark mb-1">
                                        {{ $isFiltered ? 'Riwayat pelanggaran tidak ditemukan' : 'Hebat! Kamu belum memiliki catatan pelanggaran' }}
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        @if ($isFiltered)
                                            Tidak ada data yang cocok dengan filter pencarianmu.
                                            <a href="{{ route('pelanggaran-saya.index') }}" class="text-primary fw-medium">Reset filter</a>
                                        @else
                                            Pertahankan terus kedisiplinan dan performa terbaikmu selama magang!
                                        @endif
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="plg-footer">
            <div class="plg-footer-info">
                @if ($data->total() > 0)
                    Menampilkan {{ $data->firstItem() }} sampai {{ $data->lastItem() }} dari {{ $data->total() }} data pelanggaran
                @else
                    Menampilkan 0 data pelanggaran
                @endif
            </div>

            @if ($data->total() > 0)
                @php
                    $paginator = $data->withQueryString();
                @endphp
                <ul class="plg-pagination">
                    <li class="page-item {{ $paginator->onFirstPage() ? 'disabled' : '' }}">
                        <a class="page-link" href="{{ $paginator->previousPageUrl() ?? '#' }}" aria-label="Previous">&lsaquo;</a>
                    </li>
                    @for ($page = 1; $page <= max(1, $paginator->lastPage()); $page++)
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

    {{-- Modal Detail Pelanggaran Saya (Figma 30503:23551) --}}
    <div class="modal fade plg-modal" id="modal-detail-pelanggaran" tabindex="-1" aria-labelledby="modalDetailTitle" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable" style="max-width: min(1160px, 94vw); width: 94vw;">
            <div class="modal-content">
                <div class="modal-header">
                    <div class="d-flex align-items-center gap-3">
                        <span class="d-inline-flex align-items-center justify-content-center"
                            style="width: 42px; height: 42px; border-radius: 12px; background: #eff6ff; border: 1px solid #bfdbfe; color: #2563eb; flex-shrink: 0;">
                            <i class="ti ti-file-description fs-5"></i>
                        </span>
                        <h5 class="modal-title fw-bold text-dark mb-0" id="modalDetailTitle" style="font-size: 20px;">Detail Pelanggaran Saya</h5>
                    </div>
                    <button type="button" class="plg-modal-close" data-bs-dismiss="modal" aria-label="Tutup">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="modal-body">
                    <div id="detail-loading" class="text-center py-5">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="text-muted small mt-2 mb-0">Memuat detail pelanggaran...</p>
                    </div>

                    <div id="detail-error" class="alert alert-danger d-none mb-0">
                        Gagal memuat detail pelanggaran. Silakan coba lagi.
                    </div>

                    <div id="detail-content" class="d-none">
                        {{-- 1. Informasi Peserta & Magang --}}
                        <div class="plg-detail-section">
                            <div class="plg-detail-section-head">
                                <h6 class="plg-detail-section-title">Informasi Peserta &amp; Magang</h6>
                            </div>
                            <div class="plg-detail-section-body">
                                <div class="row g-3">
                                    <div class="col-6 col-md-3">
                                        <div class="plg-meta-label">Tanggal</div>
                                        <div class="plg-meta-value" id="detail-tanggal">-</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="plg-meta-label">Divisi</div>
                                        <div class="plg-meta-value" id="detail-divisi">-</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="plg-meta-label">Tim</div>
                                        <div class="plg-meta-value" id="detail-tim">-</div>
                                    </div>
                                    <div class="col-6 col-md-3">
                                        <div class="plg-meta-label">Status Magang</div>
                                        <div>
                                            <span class="plg-badge plg-badge-ringan" id="detail-status-magang">-</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 2. Informasi Pelanggaran & Bukti --}}
                        <div class="plg-detail-section">
                            <div class="plg-detail-section-head">
                                <h6 class="plg-detail-section-title">Informasi Pelanggaran</h6>
                                <span class="plg-badge plg-badge-ringan" id="detail-kategori-poin">-</span>
                            </div>
                            <div class="plg-detail-section-body">
                                <div class="row g-3 mb-3">
                                    <div class="col-md-7">
                                        <div class="plg-meta-label">Jenis Pelanggaran</div>
                                        <div class="plg-meta-value" id="detail-jenis">-</div>
                                    </div>
                                    <div class="col-md-5">
                                        <div class="plg-meta-label">Dilaporkan oleh</div>
                                        <div class="plg-meta-value" id="detail-pelapor">-</div>
                                    </div>
                                </div>
                                <div class="mb-3">
                                    <div class="plg-meta-label">Detail / Durasi</div>
                                    <div class="plg-meta-value" id="detail-durasi">-</div>
                                </div>
                                <div>
                                    <div class="plg-meta-label">Bukti</div>
                                    <div id="detail-bukti-empty" class="text-muted small py-2">
                                        Tidak ada lampiran bukti (-)
                                    </div>
                                    <div id="detail-bukti-wrap" class="plg-bukti-card d-none">
                                        <div class="plg-bukti-preview" id="detail-bukti-preview"></div>
                                        <div class="plg-bukti-meta">
                                            <div>
                                                <div class="fw-semibold text-dark small" id="detail-bukti-nama">-</div>
                                                <div class="text-muted" style="font-size: 12px;" id="detail-bukti-info">-</div>
                                            </div>
                                            <a href="#" id="detail-bukti-link" target="_blank" rel="noopener"
                                                class="btn btn-sm fw-medium px-3 py-2"
                                                style="border-radius: 8px; background: #eff6ff; border: 1px solid #bfdbfe; color: #2563eb;">
                                                Buka Ukuran Penuh <i class="ti ti-external-link ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 3. Riwayat Frekuensi & Rekomendasi Sistem --}}
                        <div class="plg-detail-section">
                            <div class="plg-detail-section-head">
                                <h6 class="plg-detail-section-title">Riwayat Frekuensi &amp; Rekomendasi Sistem</h6>
                            </div>
                            <div class="plg-detail-section-body">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="plg-meta-label">Frekuensi Jenis</div>
                                        <div class="plg-meta-value" id="detail-frekuensi-jenis">-</div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="plg-meta-label">Frekuensi Total</div>
                                        <div class="plg-meta-value" id="detail-frekuensi-total">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- 4. Tindak Lanjut & Catatan Kepala Magang --}}
                        <div class="plg-detail-section">
                            <div class="plg-detail-section-head">
                                <h6 class="plg-detail-section-title">Tindak Lanjut &amp; Catatan Kepala Magang</h6>
                                <span class="plg-badge plg-badge-tanggungan" id="detail-status-badge">-</span>
                            </div>
                            <div class="plg-detail-section-body">
                                <div class="mb-3">
                                    <div class="plg-meta-label">Status Tindak Lanjut</div>
                                    <div class="plg-meta-value" id="detail-status-text">-</div>
                                </div>
                                <div>
                                    <div class="plg-meta-label">Catatan Kepala Magang</div>
                                    <div class="plg-note-box">
                                        <i class="ti ti-message-2 text-muted mt-1"></i>
                                        <span id="detail-catatan">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn px-4 text-white fw-medium"
                        style="background: #2563eb; border-radius: 9px; height: 42px;" data-bs-dismiss="modal">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

    @include('admin.components.custom-select-component')
@endsection

@section('script')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const totalPoinSummary = @json($summary['total_poin'] ?? 0);
            const modalEl = document.getElementById('modal-detail-pelanggaran');
            const loadingEl = document.getElementById('detail-loading');
            const errorEl = document.getElementById('detail-error');
            const contentEl = document.getElementById('detail-content');

            function formatTanggalId(dateStr) {
                if (!dateStr) return '-';
                const d = new Date(dateStr);
                if (isNaN(d.getTime())) return dateStr;
                return d.toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
            }

            function formatBytes(bytes) {
                if (!bytes) return null;
                if (bytes < 1024) return bytes + ' B';
                if (bytes < 1048576) return (bytes / 1024).toFixed(1) + ' KB';
                return (bytes / 1048576).toFixed(1) + ' MB';
            }

            function setBadgeClass(el, kategori) {
                el.classList.remove('plg-badge-ringan', 'plg-badge-sedang', 'plg-badge-berat');
                if (kategori === 'Ringan') el.classList.add('plg-badge-ringan');
                else if (kategori === 'Sedang') el.classList.add('plg-badge-sedang');
                else el.classList.add('plg-badge-berat');
            }

            document.querySelectorAll('.btn-detail-pelanggaran').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    const url = btn.dataset.url;
                    const modal = bootstrap.Modal.getOrCreateInstance(modalEl);

                    loadingEl.classList.remove('d-none');
                    errorEl.classList.add('d-none');
                    contentEl.classList.add('d-none');
                    modal.show();

                    fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                        .then(function (res) {
                            if (!res.ok) throw new Error('HTTP ' + res.status);
                            return res.json();
                        })
                        .then(function (json) {
                            const d = json.data || {};

                            document.getElementById('detail-tanggal').textContent = formatTanggalId(d.tanggal);
                            document.getElementById('detail-divisi').textContent = d.divisi || '-';
                            document.getElementById('detail-tim').textContent = d.tim || '-';

                            const stMagang = d.status_magang && d.status_magang !== '-'
                                ? 'Aktif — ' + d.status_magang.charAt(0).toUpperCase() + d.status_magang.slice(1)
                                : '-';
                            document.getElementById('detail-status-magang').textContent = stMagang;

                            const katBadge = document.getElementById('detail-kategori-poin');
                            katBadge.textContent = (d.kategori || '-') + ' • ' + (d.bobot_poin ?? 0) + ' Poin';
                            setBadgeClass(katBadge, d.kategori);

                            document.getElementById('detail-jenis').textContent = d.jenis_pelanggaran || '-';
                            document.getElementById('detail-pelapor').textContent = d.dilaporkan_oleh || '-';
                            document.getElementById('detail-durasi').textContent = d.detail_durasi || '-';

                            // Bukti
                            const buktiEmpty = document.getElementById('detail-bukti-empty');
                            const buktiWrap = document.getElementById('detail-bukti-wrap');
                            const buktiPreview = document.getElementById('detail-bukti-preview');

                            if (d.bukti && d.bukti.url) {
                                buktiEmpty.classList.add('d-none');
                                buktiWrap.classList.remove('d-none');
                                document.getElementById('detail-bukti-nama').textContent = d.bukti.nama_file || 'Lampiran';
                                document.getElementById('detail-bukti-link').href = d.bukti.url;

                                const isImg = /\.(jpe?g|png|gif|webp)$/i.test(d.bukti.nama_file || d.bukti.url);
                                buktiPreview.innerHTML = '';
                                if (isImg) {
                                    const img = document.createElement('img');
                                    img.src = d.bukti.url;
                                    img.alt = d.bukti.nama_file || 'Bukti Pelanggaran';
                                    buktiPreview.appendChild(img);
                                } else {
                                    buktiPreview.innerHTML = '<i class="ti ti-file-text" style="font-size: 36px;"></i><span class="small mt-2">Pratinjau dokumen lampiran</span>';
                                }

                                const parts = [];
                                parts.push(isImg ? 'Lampiran Foto' : 'Lampiran Dokumen');
                                const sz = formatBytes(d.bukti.ukuran);
                                if (sz) parts.push(sz);
                                if (d.bukti.waktu_unggah) parts.push('Diunggah ' + formatTanggalId(d.bukti.waktu_unggah));
                                document.getElementById('detail-bukti-info').textContent = parts.join(' • ');
                            } else {
                                buktiEmpty.classList.remove('d-none');
                                buktiWrap.classList.add('d-none');
                            }

                            // Frekuensi
                            document.getElementById('detail-frekuensi-jenis').textContent =
                                'Ke-' + (d.frekuensi_jenis ?? 0) + ' kali (' + (d.jenis_pelanggaran || '-') + ')';
                            document.getElementById('detail-frekuensi-total').textContent =
                                (d.frekuensi_total ?? 0) + ' pelanggaran (Total ' + totalPoinSummary + ' Poin)';

                            // Tindak Lanjut & Catatan
                            const statusBadge = document.getElementById('detail-status-badge');
                            statusBadge.textContent = d.status_tindak_lanjut || '-';
                            statusBadge.classList.remove('plg-badge-selesai', 'plg-badge-tanggungan');
                            statusBadge.classList.add(
                                d.status_tindak_lanjut === 'Sudah Selesai' ? 'plg-badge-selesai' : 'plg-badge-tanggungan'
                            );
                            document.getElementById('detail-status-text').textContent = d.status_tindak_lanjut || '-';
                            document.getElementById('detail-catatan').textContent = d.catatan_kepala_magang || '-';

                            loadingEl.classList.add('d-none');
                            contentEl.classList.remove('d-none');
                        })
                        .catch(function () {
                            loadingEl.classList.add('d-none');
                            errorEl.classList.remove('d-none');
                        });
                });
            });
        });
    </script>
@endsection
