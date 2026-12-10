@extends('admin.layouts.app')

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 class="mx-1">Pengaturan Sistem</h3>
        </div>
        <div class="card-body">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <form action="{{ route('administrator.setting.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <h5 class="fw-semibold mb-3">
                        <i class="ri-time-line me-1"></i> Jam Pengisian Jurnal
                    </h5>
                    <p class="text-muted small mb-3">
                        Atur rentang waktu di mana siswa diizinkan mengisi jurnal harian.
                    </p>
                    <div class="row g-3">
                        <div class="col-md-4 col-sm-6">
                            <label for="journal_start_time" class="form-label">Jam Mulai</label>
                            <input type="time" class="form-control @error('journal_start_time') is-invalid @enderror"
                                id="journal_start_time" name="journal_start_time"
                                value="{{ old('journal_start_time', $journalStartTime) }}">
                            @error('journal_start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 col-sm-6">
                            <label for="journal_end_time" class="form-label">Jam Akhir</label>
                            <input type="time" class="form-control @error('journal_end_time') is-invalid @enderror"
                                id="journal_end_time" name="journal_end_time"
                                value="{{ old('journal_end_time', $journalEndTime) }}">
                            @error('journal_end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-4 col-sm-12 d-flex align-items-end">
                            <div class="p-3 bg-light rounded w-100 text-center">
                                <small class="text-muted d-block">Rentang saat ini</small>
                                <strong class="fs-5">{{ $journalStartTime }} – {{ $journalEndTime }} WIB</strong>
                            </div>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="ri-save-line me-1"></i> Simpan Setting
                </button>
            </form>
        </div>
    </div>
@endsection
