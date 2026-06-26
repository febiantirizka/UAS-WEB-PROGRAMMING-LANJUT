@extends('layouts.app')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">

    <div>

        <h3 class="fw-bold">
            <i class="bi bi-pencil-square"></i>
            Edit Tugas
        </h3>

        <small class="text-muted">
            Perbarui data tugas kuliah
        </small>

    </div>

    <a href="{{ route('tugas.index') }}" class="btn btn-secondary">

        <i class="bi bi-arrow-left"></i>

        Kembali

    </a>

</div>

<div class="card shadow">

    <div class="card-body">

        <form action="{{ route('tugas.update',$tugas->id) }}" method="POST">

            @csrf
            @method('PUT')

            <div class="mb-3">

                <label class="form-label">

                    Judul Tugas

                </label>

                <input
                    type="text"
                    name="judul"
                    value="{{ old('judul',$tugas->judul) }}"
                    class="form-control @error('judul') is-invalid @enderror">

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

                    @php

                    $mk=[
                    'Mobile Programming',
                    'Basis Data',
                    'Cloud Computing',
                    'Analisis Sistem',
                    'Data Mining',
                    'UI/UX'
                    ];

                    @endphp

                    @foreach($mk as $item)

                    <option
                        value="{{ $item }}"
                        {{ $tugas->mata_kuliah==$item?'selected':'' }}>

                        {{ $item }}

                    </option>

                    @endforeach

                </select>

            </div>

            <div class="mb-3">

                <label>

                    Deskripsi

                </label>

                <textarea
                    rows="5"
                    name="deskripsi"
                    class="form-control">{{ old('deskripsi',$tugas->deskripsi) }}</textarea>

            </div>

            <div class="row">

                <div class="col-md-6">

                    <div class="mb-3">

                        <label>

                            Deadline

                        </label>

                        <input
                            type="date"
                            name="deadline"
                            value="{{ $tugas->deadline }}"
                            class="form-control">

                    </div>

                </div>

                <div class="col-md-6">

                    <div class="mb-3">

                        <label>

                            Prioritas

                        </label>

                        <select
                            name="prioritas"
                            class="form-select">

                            <option value="Rendah"
                            {{ $tugas->prioritas=="Rendah"?'selected':'' }}>
                                Rendah
                            </option>

                            <option value="Sedang"
                            {{ $tugas->prioritas=="Sedang"?'selected':'' }}>
                                Sedang
                            </option>

                            <option value="Tinggi"
                            {{ $tugas->prioritas=="Tinggi"?'selected':'' }}>
                                Tinggi
                            </option>

                        </select>

                    </div>

                </div>

            </div>

            <div class="mb-4">

                <label>

                    Status

                </label>

                <select
                    name="status"
                    class="form-select">

                    <option value="Belum Selesai"
                    {{ $tugas->status=="Belum Selesai"?'selected':'' }}>

                        Belum Selesai

                    </option>

                    <option value="Selesai"
                    {{ $tugas->status=="Selesai"?'selected':'' }}>

                        Selesai

                    </option>

                </select>

            </div>

            <button class="btn btn-primary">

                <i class="bi bi-save"></i>

                Update Data

            </button>

            <a href="{{ route('tugas.index') }}"
                class="btn btn-secondary">

                Batal

            </a>

        </form>

    </div>

</div>

@endsection