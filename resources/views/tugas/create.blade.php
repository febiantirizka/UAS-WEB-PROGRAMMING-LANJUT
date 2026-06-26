@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold">
            <i class="bi bi-plus-circle"></i>
            Tambah Tugas
        </h3>

        <small class="text-muted">
            Tambahkan tugas kuliah baru
        </small>

    </div>

    <a href="{{ route('tugas.index') }}" class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="card">

    <div class="card-body">

        <form action="{{ route('tugas.store') }}" method="POST">

            @csrf

            <div class="mb-3">

                <label class="form-label">

                    Judul Tugas

                </label>

                <input
                    type="text"
                    name="judul"
                    class="form-control @error('judul') is-invalid @enderror"
                    value="{{ old('judul') }}">

                @error('judul')

                <div class="invalid-feedback">

                    {{ $message }}

                </div>

                @enderror

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Mata Kuliah

                </label>

                <select
                    name="mata_kuliah"
                    class="form-select">

                    <option value="">Pilih Mata Kuliah</option>

                    <option>Mobile Programming</option>

                    <option>Basis Data</option>

                    <option>Cloud Computing</option>

                    <option>Analisis Sistem</option>

                    <option>Data Mining</option>

                    <option>UI/UX</option>

                </select>

            </div>

            <div class="mb-3">

                <label class="form-label">

                    Deskripsi

                </label>

                <textarea
                    name="deskripsi"
                    rows="5"
                    class="form-control">{{ old('deskripsi') }}</textarea>

            </div>

            <div class="row">

                <div class="col-md-6">

                    <div class="mb-3">

                        <label class="form-label">

                            Deadline

                        </label>

                        <input
                            type="date"
                            name="deadline"
                            class="form-control">

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="mb-3">

                        <label class="form-label">

                            Prioritas

                        </label>

                        <select
                            name="prioritas"
                            class="form-select">

                            <option>Rendah</option>
                            <option>Sedang</option>
                            <option>Tinggi</option>

                        </select>

                    </div>

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">

                    Status

                </label>

                <select
                    name="status"
                    class="form-select">

                    <option>Belum Selesai</option>

                    <option>Selesai</option>

                </select>

            </div>

            <button class="btn btn-success">

                <i class="bi bi-save"></i>

                Simpan

            </button>

            <button type="reset"
                class="btn btn-warning">

                <i class="bi bi-arrow-clockwise"></i>

                Reset

            </button>

        </form>

    </div>

</div>

@endsection